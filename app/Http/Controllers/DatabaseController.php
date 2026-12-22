<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class DatabaseController extends Controller
{
    public function importForm()
    {
        return view('admin.import-db');
    }

    public function import(Request $request)
    {
        $request->validate([
            'sql_file' => 'required|file|mimes:sql,txt|max:5242880',
        ]);

        $file = $request->file('sql_file');
        $filePath = $file->getRealPath();
        $content = file_get_contents($filePath);

        $statements = array_filter(array_map('trim', preg_split('/;[\r\n]+/', $content)));

        DB::beginTransaction();
        try {
            foreach ($statements as $statement) {
                if (!empty($statement) && !str_starts_with($statement, '--') && !str_starts_with($statement, 'DELIMITER')) {
                    DB::statement($statement);
                }
            }
            DB::commit();

            return back()->with('success', 'Database berhasil di-import! Clear cache setelah itu.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal import: ' . $e->getMessage());
        }
    }

    public function export()
    {
        $dbName = config('database.connections.mysql.database');
        $dbUser = config('database.connections.mysql.username');
        $dbPass = config('database.connections.mysql.password');
        $dbHost = config('database.connections.mysql.host');

        $timestamp = date('Y-m-d_His');
        $fileName = "mtn_backup_{$timestamp}.sql";
        $backupPath = storage_path("app/public/backups/{$fileName}");

        Storage::disk('public')->makeDirectory('backups');

        $command = "mysqldump --host={$dbHost} --user={$dbUser} --password=\"{$dbPass}\" {$dbName} > \"{$backupPath}\" 2>&1";
        exec($command, $output, $returnVar);

        if ($returnVar === 0 && file_exists($backupPath)) {
            return response()->download($backupPath)->deleteFileAfterSend(true);
        }

        return back()->with('error', 'Gagal export database. Pastikan mysqldump tersedia di server.');
    }
}
