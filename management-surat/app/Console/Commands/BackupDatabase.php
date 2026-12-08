<?php

namespace App\Console\Commands;

use App\Models\ActivityLog;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class BackupDatabase extends Command
{
    protected $signature = 'backup:database {--keep=14 : Jumlah file backup terbaru yang disimpan} {--path= : Direktori tujuan backup}';

    protected $description = 'Membuat backup database ke storage/app/backups dan menghapus backup lama';

    public function handle(): int
    {
        $directory = $this->option('path') ?: storage_path('app/backups');
        File::ensureDirectoryExists($directory);

        $driver = DB::connection()->getDriverName();
        $extension = $driver === 'sqlite' ? 'sqlite' : 'sql';
        $filename = 'surat-'.now()->format('Ymd-His').'-'.substr(uniqid(), -4).'.'.$extension;
        $target = $directory.'/'.$filename;

        $created = $driver === 'sqlite'
            ? $this->backupSqlite($target)
            : $this->backupMysql($target);

        if (! $created) {
            $this->error('Backup database gagal dibuat.');

            return self::FAILURE;
        }

        $keep = max(1, (int) $this->option('keep'));
        $removed = $this->pruneBackups($directory, $keep);

        ActivityLog::record('backup_created', "Membuat backup database {$filename}".($removed > 0 ? " dan menghapus {$removed} backup lama" : ''));

        $this->info("Backup database dibuat: {$filename}");

        return self::SUCCESS;
    }

    private function backupSqlite(string $target): bool
    {
        $source = DB::connection()->getDatabaseName();

        if ($source === ':memory:' || ! is_file($source)) {
            return false;
        }

        return copy($source, $target);
    }

    private function backupMysql(string $target): bool
    {
        $host = config('database.connections.mysql.host', '127.0.0.1');
        $port = config('database.connections.mysql.port', '3306');
        $database = config('database.connections.mysql.database');
        $username = config('database.connections.mysql.username');
        $password = config('database.connections.mysql.password');

        $command = sprintf(
            'MYSQL_PWD=%s mysqldump --skip-ssl --no-tablespaces -h %s -P %s -u %s %s > %s 2>/dev/null',
            escapeshellarg((string) $password),
            escapeshellarg((string) $host),
            escapeshellarg((string) $port),
            escapeshellarg((string) $username),
            escapeshellarg((string) $database),
            escapeshellarg($target)
        );

        exec($command, $output, $code);

        return $code === 0 && is_file($target) && filesize($target) > 0;
    }

    private function pruneBackups(string $directory, int $keep): int
    {
        $files = collect(File::files($directory))
            ->sortByDesc(fn ($file) => $file->getFilename())
            ->values();

        return $files->slice($keep)->reduce(function (int $removed, $file): int {
            return File::delete($file->getPathname()) ? $removed + 1 : $removed;
        }, 0);
    }
}
