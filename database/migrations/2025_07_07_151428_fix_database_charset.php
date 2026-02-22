<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * MySQL only: fix charset to utf8mb4. SQLite uses UTF-8 by default, skip.
     */
    public function up(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        // Get all table names
        $tables = DB::select('SHOW TABLES');
        $tableNames = array_map(function($table) {
            return array_values((array) $table)[0];
        }, $tables);

        foreach ($tableNames as $tableName) {
            // Convert table charset to utf8mb4
            DB::statement("ALTER TABLE `{$tableName}` CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            
            // Update all text columns to use utf8mb4
            $columns = DB::select("SHOW COLUMNS FROM `{$tableName}`");
            foreach ($columns as $column) {
                $columnName = $column->Field;
                $columnType = $column->Type;
                
                // Check if it's a text-based column that needs charset update
                if (str_contains(strtolower($columnType), 'char') || 
                    str_contains(strtolower($columnType), 'text') ||
                    str_contains(strtolower($columnType), 'varchar')) {
                    
                    // Get the current column definition
                    $columnInfo = DB::select("SHOW COLUMNS FROM `{$tableName}` WHERE Field = ?", [$columnName])[0];
                    
                    // Update column charset
                    DB::statement("ALTER TABLE `{$tableName}` MODIFY `{$columnName}` {$columnType} CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        // Get all table names
        $tables = DB::select('SHOW TABLES');
        $tableNames = array_map(function($table) {
            return array_values((array) $table)[0];
        }, $tables);

        foreach ($tableNames as $tableName) {
            // Convert back to utf8
            DB::statement("ALTER TABLE `{$tableName}` CONVERT TO CHARACTER SET utf8 COLLATE utf8_unicode_ci");
        }
    }
};
