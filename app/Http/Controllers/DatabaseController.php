<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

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

        $tables = Schema::getColumnListing('migrations');
        
        // Get all tables in database
        $tables = DB::select('SHOW TABLES');
        $tableList = array_column($tables, 'Tables_in_' . $dbName);
        
        $output = "-- Database Export: {$dbName}\n";
        $output .= "-- Generated: " . date('Y-m-d H:i:s') . "\n\n";
        
        foreach ($tableList as $table) {
            $output .= "-- ----------------------------\n";
            $output .= "-- Table structure for table {$table}\n";
            $output .= "-- ----------------------------\n";
            
            $createTable = DB::select('SHOW CREATE TABLE ' . $table);
            $output .= $createTable[0]->{'Create Table'} . ";\n\n";
            
            $output .= "-- ----------------------------\n";
            $output .= "-- Data for table {$table}\n";
            $output .= "-- ----------------------------\n";

            // Get columns for INSERT
            $columns = Schema::getColumnListing($table);
            $columnList = implode(', ', $columns);

            // Export in chunks to avoid memory issues
            $chunkSize = 1000;
            $lastId = 0;
            $hasMore = true;
            $hasIdColumn = in_array('id', $columns);

            while ($hasMore) {
                $query = DB::table($table);
                
                if ($hasIdColumn) {
                    $query->where('id', '>', $lastId)->orderBy('id');
                }
                
                $chunk = $query->limit($chunkSize)->get();

                if ($chunk->isEmpty()) {
                    $hasMore = false;
                    continue;
                }

                foreach ($chunk as $row) {
                    if ($hasIdColumn) {
                        $lastId = $row->id ?? $lastId;
                    }
                    $values = array_map(function($value) {
                        if (is_null($value)) return 'NULL';
                        if (is_numeric($value) && !is_string($value)) return $value;
                        return "'" . str_replace("'", "\\'", $value) . "'";
                    }, (array) $row);

                    $output .= 'INSERT INTO `' . $table . "` (`{$columnList}`) VALUES (" . implode(', ', $values) . ");\n";
                }
            }
            $output .= "\n";
        }

        $timestamp = date('Y-m-d_His');
        $fileName = "mtn_backup_{$timestamp}.sql";
        $backupPath = storage_path("app/public/backups/{$fileName}");

        Storage::disk('public')->makeDirectory('backups');
        file_put_contents($backupPath, $output);

        return response()->download($backupPath)->deleteFileAfterSend(true);
    }
}
