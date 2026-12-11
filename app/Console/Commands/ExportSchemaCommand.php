<?php

namespace App\Console\Commands;

use App\Services\Database\SchemaExporterService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Throwable;

class ExportSchemaCommand extends Command
{
    protected $signature = 'db:export-schema
                            {database? : اسم الـ Database (افتراضي: الـ default connection)}
                            {--format=sql : صيغة الإخراج (sql أو csv)}
                            {--output= : مسار ملف الإخراج}
                            {--tables= : قائمة الجداول مفصولة بفاصلة}
                            {--connection= : اسم الـ Connection}';

    protected $description = 'تصدير الـ Schema كامل (جداول، أعمدة، علاقات، قيود، فهارس) بدون بيانات';

    public function handle(SchemaExporterService $exporter): int
    {
        $format = strtolower($this->option('format'));
        $database = $this->argument('database') ?? $exporter->getDatabaseName();

        $this->info("🚀 جاري تصدير Schema للـ Database: {$database}");
        $this->newLine();

        $tables = $this->option('tables')
            ? array_map('trim', explode(',', $this->option('tables')))
            : null;

        $output = $this->option('output') ?? $this->getDefaultOutputPath($format);

        try {
            $this->info("📄 المسار: {$output}");
            $this->newLine();

            // نجيب عدد الجداول عشان نعمل Progress Bar
            $targetTables = $tables ?? $this->getAllTablesFromExporter($exporter);
            $totalTables = count($targetTables);

            // نعمل Progress Bar
            $bar = $this->output->createProgressBar($totalTables);
            $bar->setFormat(' %current%/%max% [%bar%] %percent:3s%% - %message%');
            $bar->setMessage('جاري البدء...');
            $bar->start();

            $onProgress = function ($current, $total, $tableName) use ($bar) {
                $bar->setMessage("جدول: {$tableName}");
                $bar->advance();
            };

            if ($format === 'csv') {
                $count = $exporter->exportToCsv($output, $tables, $onProgress);
            } else {
                $count = $exporter->exportToSql($output, $tables, $onProgress);
            }

            $bar->setMessage('✅ اكتمل!');
            $bar->finish();

            $this->newLine(2);
            $this->info("✅ تم التصدير بنجاح (" . strtoupper($format) . ")");
            $this->table(
                ['عدد ' . ($format === 'csv' ? 'الصفوف' : 'الجداول')],
                [[$count]]
            );

            $this->newLine();
            $this->info("⏰ الوقت: " . now()->format('Y-m-d H:i:s'));

            return self::SUCCESS;
        } catch (Throwable $e) {
            $this->newLine();
            $this->error('❌ فشل التصدير: ' . $e->getMessage());
            return self::FAILURE;
        }
    }

    protected function getAllTablesFromExporter(SchemaExporterService $exporter): array
    {
        $database = $exporter->getDatabaseName();
        $connection = config('database.default');

        return array_map(
            fn($r) => $r->TABLE_NAME,
            DB::connection($connection)->select(
                "SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA = ? ORDER BY TABLE_NAME",
                [$database]
            )
        );
    }

    protected function getDefaultOutputPath(string $format): string
    {
        $timestamp = now()->format('Y-m-d_His');
        $database = config('database.connections.' . config('database.default') . '.database');

        return storage_path("app/exports/{$database}_schema_{$timestamp}.{$format}");
    }
}