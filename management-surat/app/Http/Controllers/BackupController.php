<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BackupController extends Controller
{
    public function download(Request $request)
    {
        abort_unless($request->user()->canBackup(), 403, 'Anda tidak memiliki izin backup.');

        $driver = DB::connection()->getDriverName();

        if ($driver === 'sqlite') {
            $path = DB::connection()->getDatabaseName();

            ActivityLog::record('backup_download', 'Mengunduh backup database SQLite');

            return response()->download($path, 'backup-surat-'.now()->format('Ymd-His').'.sqlite');
        }

        $filename = 'backup-surat-'.now()->format('Ymd-His').'.sql';
        $tempPath = storage_path('app/'.$filename);

        $host = config('database.connections.mysql.host', '127.0.0.1');
        $port = config('database.connections.mysql.port', '3306');
        $database = config('database.connections.mysql.database');
        $username = config('database.connections.mysql.username');
        $password = config('database.connections.mysql.password');

        $command = sprintf(
            'mysqldump --skip-ssl --no-tablespaces -h %s -P %s -u %s %s %s > %s 2>/dev/null',
            escapeshellarg($host),
            escapeshellarg($port),
            escapeshellarg($username),
            $password !== null && $password !== '' ? '-p'.escapeshellarg($password) : '',
            escapeshellarg($database),
            escapeshellarg($tempPath)
        );

        exec($command, $output, $code);

        if ($code !== 0 || ! file_exists($tempPath)) {
            return back()->with('error', 'Backup gagal dibuat (mysqldump tidak tersedia).');
        }

        ActivityLog::record('backup_download', 'Mengunduh backup database MySQL');

        return response()->download($tempPath, $filename)->deleteFileAfterSend(true);
    }

    public function restore(Request $request)
    {
        abort_unless($request->user()->canBackup(), 403, 'Anda tidak memiliki izin restore.');

        $request->validate([
            'file' => ['required', 'file', 'max:51200'],
        ]);

        $driver = DB::connection()->getDriverName();
        $uploaded = $request->file('file');

        if ($driver === 'sqlite') {
            copy($uploaded->getRealPath(), DB::connection()->getDatabaseName());

            ActivityLog::record('backup_restore', 'Memulihkan database SQLite dari file');

            return back()->with('success', 'Database SQLite dipulihkan.');
        }

        $host = config('database.connections.mysql.host', '127.0.0.1');
        $port = config('database.connections.mysql.port', '3306');
        $database = config('database.connections.mysql.database');
        $username = config('database.connections.mysql.username');
        $password = config('database.connections.mysql.password');

        $command = sprintf(
            'mysql --skip-ssl -h %s -P %s -u %s %s %s < %s 2>/dev/null',
            escapeshellarg($host),
            escapeshellarg($port),
            escapeshellarg($username),
            $password !== null && $password !== '' ? '-p'.escapeshellarg($password) : '',
            escapeshellarg($database),
            escapeshellarg($uploaded->getRealPath())
        );

        exec($command, $output, $code);

        if ($code !== 0) {
            return back()->with('error', 'Restore gagal (mysql client tidak tersedia).');
        }

        ActivityLog::record('backup_restore', 'Memulihkan database MySQL dari file');

        return back()->with('success', 'Database dipulihkan.');
    }
}
