<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class BackupTest extends TestCase
{
    private string $databasePath;

    private string $backupDirectory;

    protected function setUp(): void
    {
        parent::setUp();

        $this->databasePath = tempnam(sys_get_temp_dir(), 'surat-db-');
        touch($this->databasePath);

        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => $this->databasePath,
        ]);

        DB::purge('sqlite');
        $this->artisan('migrate', ['--force' => true])->assertSuccessful();

        $this->backupDirectory = sys_get_temp_dir().'/surat-backups-'.uniqid();
        File::ensureDirectoryExists($this->backupDirectory);
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->backupDirectory);

        DB::purge('sqlite');
        @unlink($this->databasePath);

        parent::tearDown();
    }

    public function test_admin_can_download_a_database_backup(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('backup.download'))
            ->assertOk()
            ->assertDownload();

        $this->assertDatabaseHas('activity_logs', ['action' => 'backup_download']);
    }

    public function test_viewer_cannot_download_or_restore_backups(): void
    {
        $viewer = User::factory()->viewer()->create();

        $this->actingAs($viewer)->get(route('backup.download'))->assertForbidden();

        $this->actingAs($viewer)->post(route('backup.restore'), [
            'file' => UploadedFile::fake()->createWithContent('backup.sqlite', 'data'),
        ])->assertForbidden();
    }

    public function test_restore_requires_a_file(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('backup.restore'), [])
            ->assertSessionHasErrors('file');
    }

    public function test_admin_can_restore_from_an_uploaded_sqlite_backup(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('backup.restore'), [
            'file' => UploadedFile::fake()->createWithContent(
                'backup.sqlite',
                file_get_contents($this->databasePath)
            ),
        ])->assertRedirect()->assertSessionHas('success');
    }

    public function test_backup_command_creates_a_file_and_records_activity(): void
    {
        $this->artisan('backup:database', ['--path' => $this->backupDirectory])
            ->assertSuccessful();

        $files = File::files($this->backupDirectory);

        $this->assertCount(1, $files);
        $this->assertGreaterThan(0, $files[0]->getSize());

        $this->assertDatabaseHas('activity_logs', ['action' => 'backup_created']);
    }

    public function test_backup_command_prunes_older_files(): void
    {
        File::put($this->backupDirectory.'/surat-20000101-000000-aaaa.sql', 'old');
        File::put($this->backupDirectory.'/surat-20000102-000000-bbbb.sql', 'older');

        $this->artisan('backup:database', [
            '--path' => $this->backupDirectory,
            '--keep' => 2,
        ])->assertSuccessful();

        $names = collect(File::files($this->backupDirectory))
            ->map(fn ($file) => $file->getFilename())
            ->sort()
            ->values()
            ->all();

        $this->assertCount(2, $names);
        $this->assertSame('surat-20000102-000000-bbbb.sql', $names[0]);
        $this->assertStringStartsWith('surat-'.$this->todayPrefix(), $names[1]);
    }

    private function todayPrefix(): string
    {
        return now()->format('Ymd');
    }
}
