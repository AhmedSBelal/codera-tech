<?php

namespace App\Services\Database;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use InvalidArgumentException;
use RuntimeException;

class SchemaExporterService
{
    protected string $connection;
    protected string $database;

    public function __construct(?string $connection = null)
    {
        $this->connection = $connection ?? config('database.default');
        $this->database = config("database.connections.{$this->connection}.database");

        if (empty($this->database)) {
            throw new InvalidArgumentException('Database name is not configured.');
        }
    }

    // =====================================================================
    // Public API
    // =====================================================================

    /**
     * تصدير الـ Schema كامل إلى ملف SQL.
     */
    public function exportToSql(string $outputPath, ?array $tables = null, ?callable $onProgress = null): int
    {
        $this->ensureDirectory($outputPath);

        $handle = fopen($outputPath, 'w');
        if (!$handle) {
            throw new RuntimeException("Cannot open file: {$outputPath}");
        }

        try {
            $this->writeSqlHeader($handle);

            $targetTables = $tables ?? $this->getAllTables();
            $tableCount = 0;
            $totalTables = count($targetTables);

            foreach ($targetTables as $table) {
                $this->writeSqlTable($handle, $table);
                $tableCount++;

                if ($onProgress) {
                    $onProgress($tableCount, $totalTables, $table);
                }
            }

            fwrite($handle, "\nSET FOREIGN_KEY_CHECKS = 1;\n");

            return $tableCount;
        } finally {
            fclose($handle);
        }
    }

    /**
     * تصدير الـ Schema كامل إلى ملف CSV (زي الملف اللي عندك).
     */
    public function exportToCsv(string $outputPath, ?array $tables = null, ?callable $onProgress = null): int
    {
        $this->ensureDirectory($outputPath);

        $handle = fopen($outputPath, 'w');
        if (!$handle) {
            throw new RuntimeException("Cannot open file: {$outputPath}");
        }

        try {
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'table_name',
                'engine',
                'approx_rows',
                'table_comment',
                'col_pos',
                'column_name',
                'column_type',
                'is_nullable',
                'column_default',
                'extra',
                'column_key',
                'column_comment',
                'fk_name',
                'referenced_table',
                'referenced_column',
                'on_update',
                'on_delete',
                'index_details',
            ]);

            $targetTables = $tables ?? $this->getAllTables();
            $rowCount = 0;
            $totalTables = count($targetTables);
            $tableIndex = 0;

            foreach ($targetTables as $table) {
                $rowCount += $this->writeCsvTableRows($handle, $table);
                $tableIndex++;

                if ($onProgress) {
                    $onProgress($tableIndex, $totalTables, $table);
                }
            }

            return $rowCount;
        } finally {
            fclose($handle);
        }
    }

    /**
     * جلب اسم الـ Database الحالي.
     */
    public function getDatabaseName(): string
    {
        return $this->database;
    }

    // =====================================================================
    // SQL Generation
    // =====================================================================

    protected function writeSqlHeader($handle): void
    {
        $now = now()->format('Y-m-d H:i:s');

        fwrite($handle, "-- ============================================================================\n");
        fwrite($handle, "-- Database Schema Export\n");
        fwrite($handle, "-- Database: {$this->database}\n");
        fwrite($handle, "-- Generated: {$now}\n");
        fwrite($handle, "-- Engine: MySQL / InnoDB\n");
        fwrite($handle, "-- Charset: utf8mb4_unicode_ci\n");
        fwrite($handle, "-- ============================================================================\n\n");
        fwrite($handle, "SET NAMES utf8mb4;\n");
        fwrite($handle, "SET FOREIGN_KEY_CHECKS = 0;\n\n");
    }

    protected function writeSqlTable($handle, string $table): void
    {
        $meta = $this->getTableMeta($table);
        $columns = $this->getColumns($table);
        $indexes = $this->getIndexes($table);
        $fks = $this->getForeignKeys($table);

        $engine = $meta->ENGINE ?? 'InnoDB';
        $comment = $meta->TABLE_COMMENT ?? '';

        fwrite($handle, "-- ----------------------------------------------------------------------------\n");
        fwrite($handle, "-- Table: {$table}\n");
        if ($comment) {
            fwrite($handle, "-- Comment: {$comment}\n");
        }
        fwrite($handle, "-- ----------------------------------------------------------------------------\n");
        fwrite($handle, "DROP TABLE IF EXISTS `{$table}`;\n");
        fwrite($handle, "CREATE TABLE `{$table}` (\n");

        $lines = [];

        // الأعمدة
        foreach ($columns as $col) {
            $lines[] = '  ' . $this->buildColumnDefinition($col);
        }

        // Primary Key
        $pkCols = $this->extractPrimaryKeys($indexes);
        if (!empty($pkCols)) {
            $lines[] = '  PRIMARY KEY (' . $this->quoteColumns($pkCols) . ')';
        }

        // Unique Keys
        foreach ($this->extractUniqueKeys($indexes) as $name => $cols) {
            $lines[] = "  UNIQUE KEY `{$name}` (" . $this->quoteColumns($cols) . ')';
        }

        // Regular Indexes
        foreach ($this->extractRegularIndexes($indexes) as $name => $cols) {
            $lines[] = "  KEY `{$name}` (" . $this->quoteColumns($cols) . ')';
        }

        // Foreign Keys
        foreach ($this->groupForeignKeys($fks) as $fkName => $fkData) {
            $lines[] = $this->buildForeignKeyDefinition($fkName, $fkData);
        }

        fwrite($handle, implode(",\n", $lines) . "\n");
        fwrite($handle, ") ENGINE={$engine} DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;\n\n");
    }

    protected function buildColumnDefinition(object $col): string
    {
        $name = $col->COLUMN_NAME;
        $type = $col->COLUMN_TYPE;
        $nullable = $col->IS_NULLABLE === 'YES';
        $default = $col->COLUMN_DEFAULT;
        $extra = $col->EXTRA ?? '';
        $comment = $col->COLUMN_COMMENT ?? '';

        $def = "`{$name}` {$type}";
        $def .= $nullable ? ' NULL' : ' NOT NULL';

        if ($default !== null) {
            $def .= ' DEFAULT ' . $this->formatDefault($default, $extra);
        }

        if (str_contains($extra, 'auto_increment')) {
            $def .= ' AUTO_INCREMENT';
        }

        if ($comment !== '') {
            $def .= " COMMENT '" . addslashes($comment) . "'";
        }

        return $def;
    }

    protected function formatDefault($default, string $extra): string
    {
        if ($default === 'NULL') {
            return 'NULL';
        }
        if (str_contains($extra, 'DEFAULT_GENERATED') || $default === 'CURRENT_TIMESTAMP') {
            return 'CURRENT_TIMESTAMP';
        }
        if (is_numeric($default)) {
            return "'{$default}'";
        }
        return "'" . addslashes($default) . "'";
    }

    protected function buildForeignKeyDefinition(string $fkName, array $fkData): string
    {
        $localCols = array_map(fn($f) => "`{$f->COLUMN_NAME}`", $fkData);
        $refCols = array_map(fn($f) => "`{$f->REFERENCED_COLUMN_NAME}`", $fkData);
        $refTable = $fkData[0]->REFERENCED_TABLE_NAME;
        $onUpdate = $fkData[0]->UPDATE_RULE ?? 'NO ACTION';
        $onDelete = $fkData[0]->DELETE_RULE ?? 'NO ACTION';

        return "  CONSTRAINT `{$fkName}` FOREIGN KEY (" . implode(',', $localCols) . ") "
            . "REFERENCES `{$refTable}` (" . implode(',', $refCols) . ") "
            . "ON UPDATE {$onUpdate} ON DELETE {$onDelete}";
    }

    // =====================================================================
    // CSV Generation
    // =====================================================================

    protected function writeCsvTableRows($handle, string $table): int
    {
        $meta = $this->getTableMeta($table);
        $columns = $this->getColumns($table);
        $indexes = $this->getIndexes($table);
        $fks = $this->getForeignKeys($table);

        $engine = $meta->ENGINE ?? 'InnoDB';
        $rows = $meta->TABLE_ROWS ?? 0;
        $comment = $meta->TABLE_COMMENT ?? '';

        // تحويل الـ FKs إلى map حسب اسم العمود
        $fkMap = [];
        foreach ($fks as $fk) {
            $fkMap[$fk->COLUMN_NAME] = $fk;
        }

        $count = 0;
        foreach ($columns as $col) {
            $colName = $col->COLUMN_NAME;
            $fk = $fkMap[$colName] ?? null;

            fputcsv($handle, [
                $table,
                $engine,
                $rows,
                $comment,
                $col->ORDINAL_POSITION,
                $colName,
                $col->COLUMN_TYPE,
                $col->IS_NULLABLE,
                $col->COLUMN_DEFAULT,
                $col->EXTRA ?? '',
                $this->resolveColumnKey($colName, $indexes),
                $col->COLUMN_COMMENT ?? '',
                $fk->CONSTRAINT_NAME ?? null,
                $fk->REFERENCED_TABLE_NAME ?? null,
                $fk->REFERENCED_COLUMN_NAME ?? null,
                $fk->UPDATE_RULE ?? null,
                $fk->DELETE_RULE ?? null,
                $this->collectIndexDetails($colName, $indexes),
            ]);
            $count++;
        }

        return $count;
    }

    protected function resolveColumnKey(string $column, array $indexes): string
    {
        foreach ($indexes as $name => $cols) {
            foreach ($cols as $c) {
                if ($c['COLUMN_NAME'] === $column) {
                    if ($name === 'PRIMARY')
                        return 'PRI';
                    if ($c['NON_UNIQUE'] == 0 && count($cols) === 1)
                        return 'UNI';
                    return 'MUL';
                }
            }
        }
        return '';
    }

    protected function collectIndexDetails(string $column, array $indexes): string
    {
        $details = [];
        foreach ($indexes as $name => $cols) {
            foreach ($cols as $c) {
                if ($c['COLUMN_NAME'] === $column) {
                    $unique = ($name === 'PRIMARY' || $c['NON_UNIQUE'] == 0);
                    $details[] = $name . ($unique ? ' [UNIQUE]' : '') . ' (BTREE)';
                    break;
                }
            }
        }
        return implode(' | ', $details);
    }

    // =====================================================================
    // Data Fetchers (information_schema)
    // =====================================================================

    protected function getAllTables(): array
    {
        $results = DB::connection($this->connection)->select(
            "SELECT TABLE_NAME FROM information_schema.TABLES
             WHERE TABLE_SCHEMA = ? ORDER BY TABLE_NAME",
            [$this->database]
        );
        return array_map(fn($r) => $r->TABLE_NAME, $results);
    }

    protected function getTableMeta(string $table): ?object
    {
        return DB::connection($this->connection)->selectOne(
            "SELECT ENGINE, TABLE_ROWS, TABLE_COMMENT
             FROM information_schema.TABLES
             WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ?",
            [$this->database, $table]
        );
    }

    protected function getColumns(string $table): array
    {
        return DB::connection($this->connection)->select(
            "SELECT ORDINAL_POSITION, COLUMN_NAME, COLUMN_TYPE,
                    IS_NULLABLE, COLUMN_DEFAULT, EXTRA, COLUMN_COMMENT
             FROM information_schema.COLUMNS
             WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ?
             ORDER BY ORDINAL_POSITION",
            [$this->database, $table]
        );
    }

    protected function getIndexes(string $table): array
    {
        $results = DB::connection($this->connection)->select(
            "SELECT INDEX_NAME, COLUMN_NAME, NON_UNIQUE, SEQ_IN_INDEX
             FROM information_schema.STATISTICS
             WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ?
             ORDER BY INDEX_NAME, SEQ_IN_INDEX",
            [$this->database, $table]
        );

        $grouped = [];
        foreach ($results as $r) {
            $grouped[$r->INDEX_NAME][] = (array) $r;
        }
        return $grouped;
    }

    protected function getForeignKeys(string $table): array
    {
        return DB::connection($this->connection)->select(
            "SELECT kcu.CONSTRAINT_NAME,
                    kcu.COLUMN_NAME,
                    kcu.REFERENCED_TABLE_NAME,
                    kcu.REFERENCED_COLUMN_NAME,
                    rc.UPDATE_RULE,
                    rc.DELETE_RULE
             FROM information_schema.KEY_COLUMN_USAGE kcu
             JOIN information_schema.REFERENTIAL_CONSTRAINTS rc
               ON rc.CONSTRAINT_SCHEMA = kcu.CONSTRAINT_SCHEMA
              AND rc.CONSTRAINT_NAME   = kcu.CONSTRAINT_NAME
              AND rc.TABLE_NAME        = kcu.TABLE_NAME
             WHERE kcu.TABLE_SCHEMA = ?
               AND kcu.TABLE_NAME   = ?
               AND kcu.REFERENCED_TABLE_NAME IS NOT NULL",
            [$this->database, $table]
        );
    }

    // =====================================================================
    // Helpers
    // =====================================================================

    protected function extractPrimaryKeys(array $indexes): array
    {
        return $indexes['PRIMARY'] ?? [];
    }

    protected function extractUniqueKeys(array $indexes): array
    {
        $unique = [];
        foreach ($indexes as $name => $cols) {
            if ($name === 'PRIMARY')
                continue;
            if (($cols[0]['NON_UNIQUE'] ?? 1) == 0) {
                $unique[$name] = array_column($cols, 'COLUMN_NAME');
            }
        }
        return $unique;
    }

    protected function extractRegularIndexes(array $indexes): array
    {
        $regular = [];
        foreach ($indexes as $name => $cols) {
            if ($name === 'PRIMARY')
                continue;
            if (($cols[0]['NON_UNIQUE'] ?? 1) == 1) {
                $regular[$name] = array_column($cols, 'COLUMN_NAME');
            }
        }
        return $regular;
    }

    protected function groupForeignKeys(array $fks): array
    {
        $grouped = [];
        foreach ($fks as $fk) {
            $grouped[$fk->CONSTRAINT_NAME][] = $fk;
        }
        return $grouped;
    }

    protected function quoteColumns(array $cols): string
    {
        // لو الأعمدة جاية كـ array من معلومات كاملة
        if (isset($cols[0]) && is_array($cols[0]) && isset($cols[0]['COLUMN_NAME'])) {
            return implode(',', array_map(fn($c) => "`{$c['COLUMN_NAME']}`", $cols));
        }
        return implode(',', array_map(fn($c) => "`{$c}`", $cols));
    }

    protected function ensureDirectory(string $path): void
    {
        $dir = dirname($path);
        if (!File::isDirectory($dir)) {
            File::makeDirectory($dir, 0755, true);
        }
    }
}