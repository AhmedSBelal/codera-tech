<?php

namespace App\Services;

use App\Enums\BackupStatus;
use App\Enums\BackupType;
use App\Models\Backup;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\Process\Process;
use ZipArchive;

/**
 * ═══════════════════════════════════════════════════════════════════════
 *  RestoreBackupService
 * ═══════════════════════════════════════════════════════════════════════
 *  نسخة "sync" — بتتنفذ مباشرة جوه الـ request بتاع الـ Controller.
 *
 *  ⚠️ تعديل مهم (Lock): الـ Service دلوقتي *مبقاش* مسؤول عن الـ lock
 *  (restore_in_progress) نهائياً. الـ lock بقى Atomic (Cache::lock)
 *  ومُدار بالكامل من الـ Controller، لأن الـ token بتاع الـ lock (اللي
 *  يسمح بالـ release الصحيح) موجود في الـ Controller فقط طول عمر الـ
 *  request (من قبل ما نعمل new RestoreBackupService لحد ما الـ stream
 *  يقفل). الثوابت CACHE_STORE / LOCK_KEY / LOCK_TTL_SECONDS اتسابت هنا
 *  لأن الـ Controller بيرجع ليها كمصدر واحد للحقيقة (single source of
 *  truth) لأسماء الـ lock، مش لأن الـ Service بيستخدمها.
 *
 *  ⚠️ تعديل مهم (Storage): بدل ما نعمل copyDirectory فوق storage/app
 *  الحالي (وده كان بيسيب "ملفات أشباح" مش موجودة في النسخة القديمة)،
 *  دلوقتي بنعمل "Swap": ننقل الحالي جانباً، وننقل نسخة الـ backup مكانه.
 *  لو أي خطوة فشلت، بنرجّع القديم مكانه تلقائياً، *و* بنرجّع الداتابيز
 *  لحالتها قبل الاسترجاع كمان (rollbackDatabase) عشان الـ DB والـ Storage
 *  يفضلوا متطابقين مع بعض دايماً (مش DB جديد + Storage قديم أو العكس).
 */
class RestoreBackupService
{
    /**
     * أسماء ثابتة للـ lock — مستخدمة من الـ Controller بس (هو اللي بيدير
     * الـ Cache::lock() الفعلي). لازم تفضل 'file' كـ store مستقل عن MySQL
     * لأننا هنمسح كل جداول الداتابيز في خطوة drop_tables.
     */
    public const CACHE_STORE = 'restore';
    public const LOCK_KEY = 'restore_in_progress';

    /**
     * TTL شبكة أمان فقط (لو الـ process اتقفل فجأة/crash قبل ما يوصل
     * لـ finally ويعمل release). التحرير الحقيقي بيحصل فورًا لما العملية
     * تخلص عادي عبر $lock->release() في الـ Controller.
     * 3 ساعات كافية لأي restore متوقع؛ لو عندك بيانات ضخمة جداً زودها هنا.
     */
    public const LOCK_TTL_SECONDS = 3 * 60 * 60;

    /** بادئة ثابتة تتحط في أول كل سطر لوج خاص بالاسترجاع، عشان تقدر تعمل grep عليها بسهولة. */
    protected const LOG_PREFIX = '[RestoreBackup]';

    protected int $backupId;

    /** بيتنادى فور ما أي خطوة تتغير حالتها (running/done/failed) — اختياري. */
    protected ?\Closure $onStepUpdate = null;

    protected ?string $extractPath = null;
    protected ?string $zipPath = null;
    protected ?string $tempDir = null;

    /** مسار الـ SQL dump المأخوذ من الداتابيز الحالية قبل drop_tables. */
    protected ?string $preDropDumpPath = null;

    /** نفس الملف لكن مرفوع على الـ disk الدائم (نفس disk النسخ الاحتياطية). */
    protected ?string $preDropDumpRemotePath = null;

    /**
     * أثناء استعادة الـ storage: المسار المؤقت اللي نقلنا له storage/app
     * *الحالي* جانباً قبل ما نحط مكانه storage/app بتاع النسخة الاحتياطية.
     * لو فشلت أي خطوة بعد كده، بنستخدم المسار ده عشان نرجّع الحالي مكانه.
     * بيتمسح فقط لو العملية نجحت بالكامل (في cleanup)، أو بيبقى فاضي
     * (already renamed back) لو حصل rollback.
     */
    protected ?string $oldStorageAppPath = null;

    /** true لو نجحنا نستبدل storage/app الحالي بنسخة الـ backup (swap تم). */
    protected bool $storageSwapped = false;

    /**
     * صورة كاملة (snapshot) من جدول backups بالكامل — بتتاخد قبل drop_tables
     * مباشرة وبطريقة Query Builder الخام (مش Eloquent) عشان القيم (خصوصاً
     * التواريخ) تفضل بالظبط زي ما هي متخزنة في MySQL من غير أي سيريلايز.
     */
    protected ?array $backupsTableSnapshot = null;

    /** قائمة الخطوات بالترتيب — تُستخدم فقط في بناء رسالة الحالة المرجعة للـ Controller. */
    protected array $steps = [
        'emergency_backup' => 'إنشاء نسخة احتياطية طارئة من الوضع الحالي',
        'download'         => 'تنزيل ملف النسخة الاحتياطية',
        'extract'          => 'فك ضغط الملف',
        'verify'           => 'التحقق من سلامة نسخة قاعدة البيانات',
        'pre_drop_dump'    => 'أخذ نسخة أمان فورية من قاعدة البيانات الحالية',
        'drop_tables'      => 'حذف الجداول الحالية',
        'import_db'        => 'استيراد قاعدة البيانات',
        'restore_files'    => 'استعادة الملفات',
        'cleanup'          => 'تنظيف الملفات المؤقتة',
    ];

    protected array $stepsState = [];

    public function __construct(int $backupId, ?\Closure $onStepUpdate = null)
    {
        $this->backupId = $backupId;
        $this->onStepUpdate = $onStepUpdate;
    }

    /**
     * نقطة الدخول الرئيسية. بترجع array فيها status/message/steps عشان
     * الـ Controller يبعتها كـ JSON response مباشرة للـ frontend.
     *
     * @return array{status: string, message: string, steps: array}
     */
    public function restore(): array
    {
        // احتياطي: منع أي PHP timeout يقطع العملية في نص الطريق (خصوصاً في
        // mysqldump / mysql import الكبيرة). مش بديل عن ضبط الـ web server.
        @set_time_limit(0);

        $startedAt = microtime(true);

        foreach ($this->steps as $key => $label) {
            $this->stepsState[$key] = 'pending';
        }

        Log::info(self::LOG_PREFIX . ' ══════════════════════════════════════════');
        Log::info(self::LOG_PREFIX . ' بدء عملية استرجاع النسخة الاحتياطية (sync)', [
            'backup_id' => $this->backupId,
        ]);

        $backup = Backup::find($this->backupId);

        if (!$backup || $backup->status !== BackupStatus::Completed) {
            Log::error(self::LOG_PREFIX . ' فشل مبكر: النسخة الاحتياطية غير موجودة أو غير مكتملة', [
                'backup_id' => $this->backupId,
                'found' => (bool) $backup,
                'status' => $backup?->status?->value,
            ]);
            return $this->result('failed', 'النسخة الاحتياطية غير موجودة أو غير مكتملة.');
        }

        // ⚠️ المجلد المؤقت لازم يكون بره storage/app تماماً (خطوة restore_files
        // بتستبدل storage/app بالكامل وممكن الملفات المؤقتة تتمسح أو تتلخبط لو كانت جواه).
        $this->tempDir = storage_path('restore-temp');

        try {
            if (!File::exists($this->tempDir)) {
                File::makeDirectory($this->tempDir, 0755, true);
                Log::info(self::LOG_PREFIX . ' تم إنشاء المجلد المؤقت', ['path' => $this->tempDir]);
            }

            // ═══ 1. نسخة طوارئ كاملة (ملفات + قاعدة بيانات) ═══
            $this->runStep('emergency_backup', fn () => $this->createEmergencyBackup($backup->disk));

            // ═══ 2. تنزيل الملف ═══
            $this->runStep('download', function () use ($backup) {
                $this->zipPath = $this->tempDir . '/restore_' . uniqid() . '.zip';
                $this->downloadToLocal($backup->disk, $backup->path, $this->zipPath);

                if (!File::exists($this->zipPath) || File::size($this->zipPath) === 0) {
                    throw new \Exception('فشل تنزيل ملف النسخة الاحتياطية أو الملف فارغ.');
                }
            });

            // ═══ 3. فك الضغط ═══
            $this->runStep('extract', function () {
                $this->extractPath = $this->tempDir . '/extract_' . uniqid();
                File::makeDirectory($this->extractPath, 0755, true);

                $zip = new ZipArchive();
                if ($zip->open($this->zipPath) !== true) {
                    throw new \Exception('تعذر فتح ملف الأرشيف (Zip). قد يكون الملف تالفاً.');
                }
                $zip->extractTo($this->extractPath);
                $zip->close();
            });

            // ═══ 4. التحقق من الـ dump ═══
            $dbDumpFile = null;
            $storageExtractPath = null;

            $this->runStep('verify', function () use (&$dbDumpFile, &$storageExtractPath) {
                $dbDumpsPath = $this->findDirectoryRecursively($this->extractPath, 'db-dumps');

                if (!$dbDumpsPath) {
                    throw new \Exception('النسخة الاحتياطية لا تحتوي على نسخة من قاعدة البيانات (مجلد db-dumps غير موجود) — تم إيقاف الاسترجاع لحماية البيانات الحالية.');
                }

                foreach (File::allFiles($dbDumpsPath) as $file) {
                    if (str_ends_with($file->getFilename(), '.sql') || str_ends_with($file->getFilename(), '.sql.gz')) {
                        $dbDumpFile = $file->getPathname();
                        break;
                    }
                }

                if (!$dbDumpFile || !File::exists($dbDumpFile) || File::size($dbDumpFile) === 0) {
                    throw new \Exception('ملف نسخة قاعدة البيانات غير موجود أو فارغ — تم إيقاف الاسترجاع لحماية البيانات الحالية.');
                }

                $storageExtractPath = $this->findDirectoryRecursively($this->extractPath, 'storage');
                if (!$storageExtractPath || !File::isDirectory($storageExtractPath . '/app')) {
                    throw new \Exception('النسخة الاحتياطية لا تحتوي على مجلد storage/app المتوقع — تم إيقاف الاسترجاع لحماية البيانات الحالية.');
                }
            });

            // ═══ 5. SQL dump فوري من الداتابيز الحالية قبل حذفها ═══
            $this->runStep('pre_drop_dump', function () use ($backup) {
                $this->preDropDumpPath = $this->tempDir . '/pre_drop_' . uniqid() . '.sql';
                $this->dumpCurrentDatabase($this->preDropDumpPath);

                $this->preDropDumpRemotePath = $this->uploadPreDropDumpToDisk($backup->disk, $this->preDropDumpPath);
            });

            // ═══ 6. حذف الجداول ═══
            $this->runStep('drop_tables', function () {

                Artisan::call('down', [
                    '--retry' => 60,
                ]);

                if (Schema::hasTable('backups')) {
                    $this->backupsTableSnapshot = DB::table('backups')
                        ->get()
                        ->map(fn ($row) => (array) $row)
                        ->all();

                    Log::info(self::LOG_PREFIX . ' تم أخذ صورة من جدول backups قبل الحذف', [
                        'rows_count' => count($this->backupsTableSnapshot),
                    ]);
                }

                $this->dropAllTables();
            });

            // ═══ 7. استيراد قاعدة البيانات (مع rollback تلقائي لو فشل) ═══
            $this->runStep('import_db', function () use ($dbDumpFile) {
                try {
                    $this->importDatabase($dbDumpFile);

                    // نرجّع جدول backups لحالته الصح (زي ما كان فعلياً قبل
                    // الاسترجاع)، بدل الصورة القديمة اللي جت مع النسخة المستوردة.
                    $this->restoreBackupsTableSnapshot();

                    // نفضّي جدول jobs عشان نمنع أي queued jobs قديمة/أشباح
                    // (جايه مع النسخة المستوردة) من التنفيذ على البيانات الجديدة.
                    $this->cleanupStaleJobs();
                } catch (\Throwable $importException) {
                    // فشل استيراد النسخة الجديدة → نرجّع الداتابيز لحالتها
                    // قبل الاسترجاع (rollback موحّد، مستخدم كمان لو فشلت
                    // استعادة الـ storage بعد كده).
                    $this->rollbackDatabase($importException, 'استيراد قاعدة البيانات الجديدة');
                }
            });

            // ═══ 8. استعادة الملفات (Swap بدل Copy فوق الموجود) ═══
            $this->runStep('restore_files', function () use ($storageExtractPath) {
                try {
                    $this->swapStorageApp($storageExtractPath . '/app');
                } catch (\Throwable $storageException) {
                    // ⚠️ الداتابيز اتستوردت بنجاح في الخطوة اللي قبل كده، لكن
                    // استبدال الملفات فشل. لو سبنا الحال كده هيبقى عندنا:
                    // DB = النسخة الجديدة، Storage = النسخة القديمة (أو نص/نص).
                    // عشان نضمن إن الاتنين يفضلوا متطابقين دايماً، بنرجّع
                    // الداتابيز كمان لحالتها قبل الاسترجاع (نفس آلية الـ
                    // rollback المستخدمة في فشل استيراد الداتابيز).
                    $this->rollbackDatabase($storageException, 'استعادة ملفات التخزين (storage/app)');
                }
            });

            // ═══ 9. تنظيف ═══
            $this->runStep('cleanup', function () {
                Artisan::call('cache:clear');
                Artisan::call('config:clear');
                Artisan::call('view:clear');
                $this->cleanupTempFiles(keepPreDropDump: false);
                Artisan::call('up');
            });

            $elapsed = round(microtime(true) - $startedAt, 2);
            Log::info(self::LOG_PREFIX . ' ✅ اكتملت عملية الاسترجاع بنجاح', [
                'backup_id' => $this->backupId,
                'elapsed_seconds' => $elapsed,
            ]);
            Log::info(self::LOG_PREFIX . ' ══════════════════════════════════════════');

            return $this->result('completed', 'تم استرجاع النسخة الاحتياطية بنجاح.');

        } catch (\Throwable $e) {
            foreach ($this->stepsState as $key => $state) {
                if ($state === 'running') {
                    $this->stepsState[$key] = 'failed';
                }
            }

            $failureMessage = 'فشل الاسترجاع: ' . $e->getMessage();

            if ($this->preDropDumpPath) {
                $failureMessage .= ' | نسخة الأمان الفورية من قاعدة البيانات (قبل الحذف) متاحة محلياً في: '
                    . $this->preDropDumpPath;
                if ($this->preDropDumpRemotePath) {
                    $failureMessage .= ' وأيضاً على الـ disk في: ' . $this->preDropDumpRemotePath;
                }
            }

            $elapsed = round(microtime(true) - $startedAt, 2);

            Log::error(self::LOG_PREFIX . ' ❌ فشلت عملية الاسترجاع', [
                'backup_id' => $this->backupId,
                'elapsed_seconds' => $elapsed,
                'message' => $failureMessage,
                'exception_class' => get_class($e),
                'exception_message' => $e->getMessage(),
                'exception_file' => $e->getFile(),
                'exception_line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
                'pre_drop_dump_local' => $this->preDropDumpPath,
                'pre_drop_dump_remote' => $this->preDropDumpRemotePath,
                'storage_swapped' => $this->storageSwapped,
                'steps_state' => $this->stepsState,
            ]);
            Log::error(self::LOG_PREFIX . ' ══════════════════════════════════════════');

            // ⚠️ لازم نحافظ على preDropDumpPath عند الفشل ومنمسحوش، عشان يفضل
            // آخر نسخة سليمة من الداتابيز موجودة لحد ما حد يتأكد ويمسحها يدوياً.
            $this->cleanupTempFiles(keepPreDropDump: true);

            try {
                Artisan::call('up');
            } catch (\Throwable $upException) {
                Log::critical(self::LOG_PREFIX . ' فشل إرجاع الموقع من maintenance mode بعد فشل الاسترجاع', [
                    'error' => $upException->getMessage(),
                ]);
            }

            return $this->result('failed', $failureMessage);
        }

        // ⚠️ ملحوظة: مبقاش فيه finally بتاع لock هنا. إدارة الـ lock بقت
        // بالكامل مسؤولية الـ Controller (Cache::lock الحقيقي)، لأنه هو اللي
        // ماسك الـ token طول عمر الـ request. شوف BackupController::restore().
    }

    /**
     * غلاف موحّد لأي خطوة: بيسجل START قبل التنفيذ، وDONE بعد النجاح
     * (مع الوقت المستغرق بالثانية)، وبيبعت تحديث فوري (running/done/failed)
     * لأي مستمع خارجي عبر $onStepUpdate (لو موجود).
     */
    protected function runStep(string $key, \Closure $callback): void
    {
        $this->stepsState[$key] = 'running';
        $label = $this->steps[$key] ?? $key;
        $stepStartedAt = microtime(true);

        Log::info(self::LOG_PREFIX . " ▶ START step={$key} ({$label})", [
            'backup_id' => $this->backupId,
        ]);

        $this->emit($key, 'running', $label);

        try {
            $callback();
        } catch (\Throwable $e) {
            $this->stepsState[$key] = 'failed';
            $this->emit($key, 'failed', $label);
            throw $e;
        }

        $this->stepsState[$key] = 'done';
        $elapsed = round(microtime(true) - $stepStartedAt, 2);

        Log::info(self::LOG_PREFIX . " ✔ DONE  step={$key} ({$label})", [
            'backup_id' => $this->backupId,
            'elapsed_seconds' => $elapsed,
        ]);

        $this->emit($key, 'done', $label);
    }

    protected function emit(string $key, string $status, string $label): void
    {
        if ($this->onStepUpdate) {
            ($this->onStepUpdate)([
                'key' => $key,
                'label' => $label,
                'status' => $status,
            ]);
        }
    }

    protected function result(string $status, string $message): array
    {
        $stepsList = [];
        foreach ($this->steps as $key => $label) {
            $stepsList[] = [
                'key' => $key,
                'label' => $label,
                'status' => $this->stepsState[$key] ?? 'pending',
            ];
        }

        return [
            'status' => $status,
            'message' => $message,
            'steps' => $stepsList,
        ];
    }

    protected function createEmergencyBackup(string $diskName): void
    {
        $filename = 'emergency-' . now()->format('Y-m-d-His') . '.zip';
        $filePath = config('backup.backup.name') . '/' . $filename;

        Log::info(self::LOG_PREFIX . ' جاري تشغيل أمر backup:run لإنشاء نسخة طوارئ', [
            'disk' => $diskName,
            'filename' => $filename,
        ]);

        $result = Artisan::call('backup:run', [
            '--only-to-disk' => $diskName,
            '--filename' => $filename,
        ]);

        if ($result !== 0) {
            throw new \Exception('فشل إنشاء النسخة الاحتياطية الطارئة قبل الاسترجاع. (exit code: ' . $result . ')');
        }

        $disk = Storage::disk($diskName);
        $size = $disk->exists($filePath) ? $disk->size($filePath) : 0;

        if (!$disk->exists($filePath) || $size === 0) {
            throw new \Exception('تم تنفيذ أمر النسخ الاحتياطي الطارئ لكن الملف الناتج غير موجود أو فارغ.');
        }

        $dbName = config('database.connections.mysql.database');
        $dbSizeQuery = DB::select(
            "SELECT SUM(data_length + index_length) AS size FROM information_schema.tables WHERE table_schema = '{$dbName}'"
        );
        $dbSize = $dbSizeQuery[0]->size ?? 0;

        Backup::create([
            'filename' => $filename,
            'disk' => $diskName,
            'path' => $filePath,
            'size' => $size,
            'db_size' => $dbSize, 
            'type' => BackupType::Full,
            'status' => BackupStatus::Completed,
        ]);

        Log::info(self::LOG_PREFIX . ' تم إنشاء نسخة الطوارئ بنجاح', [
            'path' => $filePath,
            'size_bytes' => $size,
        ]);
    }

    /**
     * حذف كل جداول قاعدة البيانات الحالية (helper مستخدم من drop_tables
     * ومن rollbackDatabase عند الحاجة لإعادة الحذف قبل استيراد النسخة القديمة).
     */
    protected function dropAllTables(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        $tables = DB::select('SHOW TABLES');
        Log::info(self::LOG_PREFIX . ' عدد الجداول المطلوب حذفها', ['count' => count($tables)]);
        foreach ($tables as $table) {
            $tableName = array_values((array) $table)[0];
            DB::statement("DROP TABLE IF EXISTS `$tableName`");
        }
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }

    /**
     * ═══ Helper موحّد لعمل Rollback للداتابيز لحالتها قبل الاسترجاع ═══
     *
     * بيتنادى من مكانين:
     *   1) فشل استيراد قاعدة البيانات الجديدة (import_db).
     *   2) فشل استعادة ملفات الـ storage *بعد* ما الداتابيز اتستوردت بنجاح
     *      (restore_files) — عشان الداتابيز ماتفضلش "جديدة" في حين إن
     *      الـ storage اتقفل ورجع للحالة القديمة (أو العكس).
     *
     * دايماً بترمي Exception في النهاية (سواء نجح الـ rollback أو فشل)،
     * عشان الخطوة اللي نادتها تتسجل failed بشكل صحيح والعملية العامة
     * ترجع "فشل" برسالة واضحة لحالة النظام الحالية.
     */
    protected function rollbackDatabase(\Throwable $originalException, string $contextLabel): never
    {
        Log::error(self::LOG_PREFIX . " فشل: {$contextLabel}، جاري محاولة استرجاع الداتابيز السابقة تلقائياً (rollback)", [
            'backup_id' => $this->backupId,
            'error' => $originalException->getMessage(),
        ]);

        try {
            $this->dropAllTables();
            $this->importDatabase($this->preDropDumpPath);

            Log::warning(self::LOG_PREFIX . ' نجح الـ rollback التلقائي للداتابيز', [
                'backup_id' => $this->backupId,
                'context' => $contextLabel,
            ]);

            throw new \Exception(
                "فشل: {$contextLabel}، لكن تم استرجاع قاعدة البيانات إلى حالتها قبل الاسترجاع تلقائياً بنجاح (النظام رجع لوضعه الطبيعي). "
                . 'السبب الأصلي: ' . $originalException->getMessage()
            );
        } catch (\Throwable $rollbackException) {
            Log::critical(self::LOG_PREFIX . ' فشل الـ rollback التلقائي للداتابيز أيضاً — الداتابيز بلا نسخة صالحة، مطلوب تدخل يدوي فوري', [
                'backup_id' => $this->backupId,
                'context' => $contextLabel,
                'original_error' => $originalException->getMessage(),
                'rollback_error' => $rollbackException->getMessage(),
                'pre_drop_dump_local' => $this->preDropDumpPath,
                'pre_drop_dump_remote' => $this->preDropDumpRemotePath,
            ]);

            throw new \Exception(
                "فشل: {$contextLabel}، وفشلت أيضاً محاولة استرجاع قاعدة البيانات السابقة تلقائياً. "
                . 'يجب التدخل اليدوي الفوري باستخدام النسخة الاحتياطية الطارئة التي تم إنشاؤها قبل بدء العملية. '
                . 'الخطأ الأصلي: ' . $originalException->getMessage()
                . ' | خطأ استرجاع النسخة السابقة: ' . $rollbackException->getMessage()
            );
        }
    }

    /**
     * ═══ استبدال (Swap) storage/app الحالي بنسخة الـ backup ═══
     *
     * بدل نسخ محتويات الـ backup فوق الموجود (وده كان بيسيب ملفات قديمة
     * مش موجودة في النسخة القديمة نفسها)، بننقل المجلد الحالي جانباً كامل،
     * وبعدين ننقل مجلد الـ backup مكانه. العمليتين rename (مش copy)، يعني
     * سريعتين وآمنتين حتى مع آلاف الملفات، وعلى نفس الـ filesystem مفيش
     * فرصة لحالة "نص الملفات القديمة + نص الجديدة".
     *
     * لو أي خطوة فشلت، بنحاول نرجّع القديم مكانه فورًا قبل ما نرمي الخطأ،
     * عشان أقل حاجة نضمنها: الـ storage يفضل زي ما كان قبل الاسترجاع
     * (حتى لو العملية كلها فشلت).
     */
    protected function swapStorageApp(string $newAppPath): void
    {
        if (!File::isDirectory($newAppPath)) {
            throw new \Exception('مجلد storage/app داخل النسخة الاحتياطية غير موجود أو غير صالح.');
        }

        $currentAppPath = storage_path('app');
        $this->oldStorageAppPath = $this->tempDir . '/app-old-' . uniqid();

        Log::info(self::LOG_PREFIX . ' جاري استبدال storage/app (swap)', [
            'current' => $currentAppPath,
            'new_from_backup' => $newAppPath,
            'old_will_move_to' => $this->oldStorageAppPath,
        ]);

        // 1) ننقل الحالي جانباً (لو موجود أصلاً).
        if (File::isDirectory($currentAppPath)) {
            if (!@rename($currentAppPath, $this->oldStorageAppPath)) {
                throw new \Exception('فشل نقل مجلد storage/app الحالي جانباً قبل استبداله (تأكد من صلاحيات الملفات).');
            }
        }

        // 2) ننقل نسخة الـ backup لمكان storage/app.
        if (!@rename($newAppPath, $currentAppPath)) {
            // Rollback فوري: نرجّع القديم مكانه قبل ما نرمي الخطأ.
            if (File::isDirectory($this->oldStorageAppPath)) {
                @rename($this->oldStorageAppPath, $currentAppPath);
                Log::warning(self::LOG_PREFIX . ' تم إرجاع storage/app القديم مكانه بعد فشل نقل نسخة الـ backup', [
                    'current' => $currentAppPath,
                ]);
            }

            throw new \Exception('فشل نقل ملفات النسخة الاحتياطية الجديدة إلى storage/app (تم إرجاع الملفات القديمة كما كانت).');
        }

        $this->storageSwapped = true;

        Log::info(self::LOG_PREFIX . ' تم استبدال storage/app بنجاح', [
            'current' => $currentAppPath,
        ]);
    }

    /**
     * ترجيع جدول backups لحالته الصح بعد نجاح import_db مباشرة.
     */
    protected function restoreBackupsTableSnapshot(): void
    {
        if ($this->backupsTableSnapshot === null) {
            return;
        }

        try {
            DB::table('backups')->truncate();

            if (!empty($this->backupsTableSnapshot)) {
                DB::table('backups')->insert($this->backupsTableSnapshot);
            }

            Log::info(self::LOG_PREFIX . ' تم إرجاع جدول backups لحالته الصح بعد الاستيراد', [
                'rows_count' => count($this->backupsTableSnapshot),
            ]);
        } catch (\Throwable $e) {
            Log::warning(self::LOG_PREFIX . ' تعذر إرجاع صورة جدول backups بعد الاستيراد: ' . $e->getMessage(), [
                'backup_id' => $this->backupId,
            ]);
        }
    }

    protected function cleanupStaleJobs(): void
    {
        if (!Schema::hasTable('jobs')) {
            return;
        }

        try {
            $count = DB::table('jobs')->count();
            DB::table('jobs')->truncate();

            Log::info(self::LOG_PREFIX . ' تم تفريغ جدول jobs بعد الاستيراد لمنع تنفيذ jobs قديمة/أشباح من النسخة المسترجعة', [
                'backup_id' => $this->backupId,
                'removed_count' => $count,
            ]);
        } catch (\Throwable $e) {
            Log::warning(self::LOG_PREFIX . ' تعذر تفريغ جدول jobs بعد الاستيراد: ' . $e->getMessage(), [
                'backup_id' => $this->backupId,
            ]);
        }
    }

    protected function downloadToLocal(string $diskName, string $remotePath, string $localPath): void
    {
        Log::info(self::LOG_PREFIX . ' جاري تنزيل ملف النسخة الاحتياطية', [
            'disk' => $diskName,
            'remote_path' => $remotePath,
            'local_path' => $localPath,
        ]);

        $disk = Storage::disk($diskName);

        if (!$disk->exists($remotePath)) {
            throw new \Exception('ملف النسخة الاحتياطية غير موجود على القرص: ' . $remotePath);
        }

        $remoteStream = $disk->readStream($remotePath);
        if ($remoteStream === null || $remoteStream === false) {
            throw new \Exception('تعذر فتح ملف النسخة الاحتياطية للقراءة.');
        }

        $localStream = fopen($localPath, 'w+');
        if ($localStream === false) {
            fclose($remoteStream);
            throw new \Exception('تعذر إنشاء الملف المؤقت محلياً.');
        }

        stream_copy_to_stream($remoteStream, $localStream);

        fclose($localStream);
        if (is_resource($remoteStream)) {
            fclose($remoteStream);
        }

        Log::info(self::LOG_PREFIX . ' تم تنزيل الملف بنجاح', [
            'local_path' => $localPath,
            'size_bytes' => File::exists($localPath) ? File::size($localPath) : 0,
        ]);
    }

    protected function dumpCurrentDatabase(string $outputPath): void
    {
        $dbName = config('database.connections.mysql.database');
        $dbUser = config('database.connections.mysql.username');
        $dbPass = config('database.connections.mysql.password');
        $dbHost = config('database.connections.mysql.host');
        $dbPort = config('database.connections.mysql.port', 3306);

        Log::info(self::LOG_PREFIX . ' جاري تنفيذ mysqldump للنسخة الحالية', [
            'db' => $dbName,
            'host' => $dbHost,
            'port' => $dbPort,
            'output' => $outputPath,
        ]);

        $command = sprintf(
            'mysqldump --user=%s --host=%s --port=%s %s > %s',
            escapeshellarg($dbUser),
            escapeshellarg($dbHost),
            escapeshellarg($dbPort),
            escapeshellarg($dbName),
            escapeshellarg($outputPath)
        );

        $process = Process::fromShellCommandline($command);
        $process->setEnv(['MYSQL_PWD' => $dbPass]);
        $process->setTimeout((int) env('DB_DUMP_TIMEOUT', 1800));
        $process->run();

        if (!$process->isSuccessful() || !File::exists($outputPath) || File::size($outputPath) === 0) {
            throw new \Exception('فشل أخذ نسخة أمان فورية من قاعدة البيانات الحالية: ' . $process->getErrorOutput());
        }

        Log::info(self::LOG_PREFIX . ' تم أخذ الـ pre-drop dump بنجاح', [
            'output' => $outputPath,
            'size_bytes' => File::size($outputPath),
        ]);
    }

    protected function uploadPreDropDumpToDisk(string $diskName, string $localDumpPath): ?string
    {
        try {
            $remotePath = config('backup.backup.name') . '/pre-drop-dumps/' . basename($localDumpPath);

            $disk = Storage::disk($diskName);
            $stream = fopen($localDumpPath, 'r');
            if ($stream === false) {
                throw new \Exception('تعذر فتح ملف الـ dump المحلي للرفع.');
            }

            $disk->put($remotePath, $stream);
            if (is_resource($stream)) {
                fclose($stream);
            }

            if (!$disk->exists($remotePath)) {
                throw new \Exception('اكتمل الرفع لكن الملف غير موجود على الـ disk.');
            }

            Log::info(self::LOG_PREFIX . ' تم رفع نسخة الـ pre-drop dump للـ disk الدائم بنجاح', [
                'remote_path' => $remotePath,
            ]);

            return $remotePath;
        } catch (\Throwable $e) {
            Log::warning(self::LOG_PREFIX . ' تعذر رفع نسخة pre-drop dump لل disk الدائم، هنعتمد على النسخة المحلية فقط: ' . $e->getMessage(), [
                'backup_id' => $this->backupId,
                'local_path' => $localDumpPath,
            ]);
            return null;
        }
    }

    protected function importDatabase(string $dbDumpFile): void
    {
        $dbName = config('database.connections.mysql.database');
        $dbUser = config('database.connections.mysql.username');
        $dbPass = config('database.connections.mysql.password');
        $dbHost = config('database.connections.mysql.host');
        $dbPort = config('database.connections.mysql.port', 3306);

        $isGzipped = str_ends_with($dbDumpFile, '.gz');

        Log::info(self::LOG_PREFIX . ' جاري استيراد قاعدة البيانات', [
            'dump_file' => $dbDumpFile,
            'gzipped' => $isGzipped,
        ]);

        if ($isGzipped) {
            $command = sprintf(
                'zcat %s | mysql --user=%s --host=%s --port=%s %s',
                escapeshellarg($dbDumpFile),
                escapeshellarg($dbUser),
                escapeshellarg($dbHost),
                escapeshellarg($dbPort),
                escapeshellarg($dbName)
            );
        } else {
            $command = sprintf(
                'mysql --user=%s --host=%s --port=%s %s < %s',
                escapeshellarg($dbUser),
                escapeshellarg($dbHost),
                escapeshellarg($dbPort),
                escapeshellarg($dbName),
                escapeshellarg($dbDumpFile)
            );
        }

        $process = Process::fromShellCommandline($command);
        $process->setEnv(['MYSQL_PWD' => $dbPass]);
        $process->setTimeout((int) env('DB_IMPORT_TIMEOUT', 3600)); // ساعة default
        $process->run();

        if (!$process->isSuccessful()) {
            throw new \Exception('فشل استيراد قاعدة البيانات: ' . $process->getErrorOutput());
        }

        Log::info(self::LOG_PREFIX . ' تم استيراد قاعدة البيانات بنجاح', [
            'dump_file' => $dbDumpFile,
        ]);
    }

    protected function findDirectoryRecursively(string $basePath, string $targetDirName): ?string
    {
        if (!File::exists($basePath)) {
            return null;
        }

        $directPath = $basePath . '/' . $targetDirName;
        if (File::isDirectory($directPath)) {
            return $directPath;
        }

        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($basePath, \FilesystemIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::SELF_FIRST
        );

        foreach ($iterator as $item) {
            if ($item->isDir() && $item->getFilename() === $targetDirName) {
                return $item->getPathname();
            }
        }

        return null;
    }

    /**
     * تنظيف الملفات المؤقتة. أصبحت تشمل كمان $oldStorageAppPath (نسخة
     * storage/app القديمة اللي نقلناها جانباً وقت الـ swap):
     *   - لو العملية نجحت بالكامل: المسار ده لسه موجود وفيه الملفات القديمة
     *     اللي بقت غير مطلوبة → بيتمسح هنا.
     *   - لو حصل rollback (فشل واسترجعنا القديم مكانه): المسار ده أصلاً
     *     بقى فاضي (اتعمله rename رجوع) فـ File::exists() هترجع false ومفيش
     *     أي حاجة تتمسح — استدعاء آمن في الحالتين.
     */
    protected function cleanupTempFiles(bool $keepPreDropDump = false): void
    {
        if ($this->extractPath && File::exists($this->extractPath)) {
            File::deleteDirectory($this->extractPath);
        }
        if ($this->zipPath && File::exists($this->zipPath)) {
            File::delete($this->zipPath);
        }
        if ($this->oldStorageAppPath && File::exists($this->oldStorageAppPath)) {
            File::deleteDirectory($this->oldStorageAppPath);
        }

        // عند الفشل: ده ممكن يكون آخر نسخة سليمة موجودة محلياً — منمسحوش أبداً.
        if (!$keepPreDropDump && $this->preDropDumpPath && File::exists($this->preDropDumpPath)) {
            File::delete($this->preDropDumpPath);
        }

        Log::info(self::LOG_PREFIX . ' تم تنظيف الملفات المؤقتة', [
            'kept_pre_drop_dump' => $keepPreDropDump,
        ]);
    }
}