<?php

namespace App\Services;

use App\Enums\BackupStatus;
use App\Enums\BackupType;
use App\Models\Backup;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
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
 *  نسخة "sync" من RestoreBackupJob القديمة — بدون Queue وبدون ShouldQueue.
 *  بتتنفذ مباشرة جوه الـ request بتاع الـ Controller، يعني الـ request
 *  هيفضل مفتوح (المستخدم هيستنى) لحد ما العملية كلها تخلص (نجاح أو فشل).
 *
 *  ⚠️ ملاحظة مهمة جداً (لازم تاخدها في اعتبارك في الـ production):
 *  عمليات زي فك ضغط ملفات كبيرة + mysqldump + mysql import ممكن تاخد وقت
 *  طويل (دقايق). لازم تتأكد إن:
 *    - PHP: max_execution_time / max_input_time كافيين (إحنا بنعمل
 *      set_time_limit(0) جوه الكود نفسه كحل احتياطي).
 *    - Web server (nginx / Apache / proxy زي Cloudflare): الـ timeout بتاعه
 *      أكبر من وقت العملية المتوقع، وإلا الـ connection هتتقفل والمستخدم
 *      هياخد خطأ 504 حتى لو العملية شغالة فعلياً في الخلفية على السيرفر.
 *    - لو بتستخدم php-fpm: fastcgi_read_timeout / request_terminate_timeout.
 *
 *  ═══ نظام الـ Logging ═══
 *  كل خطوة بتتسجل بـ 3 حالات ممكنة في اللوج (storage/logs/laravel.log):
 *    [RestoreBackup] START step=xxx   -> لما الخطوة تبدأ
 *    [RestoreBackup] DONE  step=xxx   -> لما الخطوة تخلص بنجاح (مع الوقت المستغرق)
 *    [RestoreBackup] FAILED step=xxx  -> لما الخطوة تفشل (مع سبب الفشل والـ trace)
 *  ده بيخليك لو حصلت مشكلة تقدر تفتح اللوج وتلاقي فوراً:
 *    1) إيه آخر خطوة اتسجلت START ومحصلش بعدها DONE ولا FAILED -> يبقى
 *       العملية اتقفلت / اتقتلت فجأة وهي في الخطوة دي (مثلاً timeout).
 *    2) لو فيه FAILED -> هتلاقي اسم الخطوة + رسالة الخطأ + الـ stack trace كامل.
 *
 *  ═══ الـ Progress Callback (جديد) ═══
 *  ممكن تمرر Closure اختياري للـ constructor، هيتنادى فوراً كل ما خطوة
 *  تبدأ ('running') أو تخلص ('done'/'failed') — ده بيسمح للـ Controller إنه
 *  يبعت الحالة دي فوراً للمستخدم (streaming) بدل ما يستناها كلها في الآخر.
 */
class RestoreBackupService
{
    /**
     * ⚠️ حاسم: لازم store مستقل تماماً عن MySQL لتتبع الـ lock، لأننا هنمسح
     * كل جداول الداتابيز في خطوة drop_tables (لو الـ default store عندك هو
     * 'database' فأي Cache::put بعد الحذف هيرمي QueryException).
     */
    public const CACHE_STORE = 'file';
    public const LOCK_KEY = 'restore_in_progress';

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
     * صورة كاملة (snapshot) من جدول backups بالكامل — بتتاخد قبل drop_tables
     * مباشرة وبطريقة Query Builder الخام (مش Eloquent) عشان القيم (خصوصاً
     * التواريخ) تفضل بالظبط زي ما هي متخزنة في MySQL من غير أي سيريلايز.
     *
     * جدول backups بينمسح مع باقي الجداول في drop_tables، وبيترجع بالـ
     * import_db لحالته وقت أخذ النسخة القديمة اللي بنسترجعها (يعني من غير
     * أي سجلات اتعملت بعد كده، وبقيم قديمة/غير نهائية للسجلات اللي كانت
     * موجودة وقتها). الصورة دي بترجع الجدول لحالته الصح فور ما الاستيراد يخلص.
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
        // بتعمل copy لـ storage/app وممكن الملفات المؤقتة تتمسح أو تتلخبط لو كانت جواه).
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
                // ⚠️ نلقّط صورة كاملة من جدول backups *قبل* حذفه، عشان نقدر نرجّعه
                // بالظبط زي ما كان بعد ما نستورد النسخة الجديدة (لأن استيراد
                // الداتابيز الجديدة هيرجّع جدول backups لحالته القديمة وقت
                // أخذ tلك النسخة، مش لحالته الحالية دلوقتي).
                // ⚠️ مهم: بنستخدم Query Builder الخام (DB::table) مش Eloquent،
                // عشان القيم (خصوصاً حقول التاريخ) تفضل بالظبط زي ما هي متخزنة
                // في MySQL (Y-m-d H:i:s) من غير أي سيريلايز لصيغة ISO8601 اللي
                // Eloquent بيعملها للـ datetime casts — لو استخدمنا Eloquent
                // هنا وحطينا القيم دي في insert() خام تاني، MySQL هيرفضها
                // بخطأ "Incorrect datetime value".
                if (Schema::hasTable('backups')) {
                    $this->backupsTableSnapshot = DB::table('backups')
                        ->get()
                        ->map(fn ($row) => (array) $row)
                        ->all();

                    Log::info(self::LOG_PREFIX . ' تم أخذ صورة من جدول backups قبل الحذف', [
                        'rows_count' => count($this->backupsTableSnapshot),
                    ]);
                }

                DB::statement('SET FOREIGN_KEY_CHECKS=0;');
                $tables = DB::select('SHOW TABLES');
                Log::info(self::LOG_PREFIX . ' عدد الجداول المطلوب حذفها', ['count' => count($tables)]);
                foreach ($tables as $table) {
                    $tableName = array_values((array) $table)[0];
                    DB::statement("DROP TABLE IF EXISTS `$tableName`");
                }
                DB::statement('SET FOREIGN_KEY_CHECKS=1;');
            });

            // ═══ 7. استيراد قاعدة البيانات (مع rollback تلقائي لو فشل) ═══
            $this->runStep('import_db', function () use ($dbDumpFile) {
                try {
                    $this->importDatabase($dbDumpFile);

                    // نرجّع جدول backups لحالته الصح (زي ما كان فعلياً قبل
                    // الاسترجاع)، بدل الصورة القديمة اللي جت مع النسخة المستوردة.
                    $this->restoreBackupsTableSnapshot();

                    // ⬅️ جديد: نفضّي جدول jobs عشان نمنع أي queued jobs قديمة/أشباح
                    // (جايه مع النسخة المستوردة) من التنفيذ على البيانات الجديدة.
                    $this->cleanupStaleJobs();
                } catch (\Throwable $importException) {
                    Log::error(self::LOG_PREFIX . ' فشل استيراد النسخة الجديدة، جاري محاولة استرجاع الداتابيز السابقة تلقائياً (rollback)', [
                        'backup_id' => $this->backupId,
                        'error' => $importException->getMessage(),
                    ]);

                    try {
                        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
                        $tables = DB::select('SHOW TABLES');
                        foreach ($tables as $table) {
                            $tableName = array_values((array) $table)[0];
                            DB::statement("DROP TABLE IF EXISTS `$tableName`");
                        }
                        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

                        $this->importDatabase($this->preDropDumpPath);

                        Log::warning(self::LOG_PREFIX . ' نجح الـ rollback التلقائي بعد فشل الاستيراد', [
                            'backup_id' => $this->backupId,
                        ]);

                        throw new \Exception(
                            'فشل استيراد النسخة الاحتياطية الجديدة، لكن تم استرجاع قاعدة البيانات السابقة تلقائياً بنجاح. السبب الأصلي: '
                            . $importException->getMessage()
                        );
                    } catch (\Throwable $rollbackException) {
                        Log::critical(self::LOG_PREFIX . ' فشل الـ rollback التلقائي أيضاً — الداتابيز بلا نسخة صالحة، مطلوب تدخل يدوي فوري', [
                            'backup_id' => $this->backupId,
                            'import_error' => $importException->getMessage(),
                            'rollback_error' => $rollbackException->getMessage(),
                            'pre_drop_dump_local' => $this->preDropDumpPath,
                            'pre_drop_dump_remote' => $this->preDropDumpRemotePath,
                        ]);

                        throw new \Exception(
                            'فشل استيراد النسخة الاحتياطية الجديدة، وفشلت أيضاً محاولة استرجاع قاعدة البيانات السابقة تلقائياً. '
                            . 'يجب التدخل اليدوي الفوري باستخدام النسخة الاحتياطية الطارئة التي تم إنشاؤها قبل بدء العملية. '
                            . 'خطأ الاستيراد الأصلي: ' . $importException->getMessage()
                            . ' | خطأ استرجاع النسخة السابقة: ' . $rollbackException->getMessage()
                        );
                    }
                }
            });

            // ═══ 8. استعادة الملفات ═══
            $this->runStep('restore_files', function () use ($storageExtractPath) {
                if (!File::copyDirectory($storageExtractPath . '/app', storage_path('app'), false)) {
                    throw new \Exception('فشل نسخ ملفات storage/app من النسخة الاحتياطية. قاعدة البيانات تم استرجاعها لكن الملفات لم تُنسخ بالكامل.');
                }
            });

            // ═══ 9. تنظيف ═══
            $this->runStep('cleanup', function () {
                Artisan::call('cache:clear');
                Artisan::call('config:clear');
                Artisan::call('view:clear');
                $this->cleanupTempFiles(keepPreDropDump: false);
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
                'steps_state' => $this->stepsState,
            ]);
            Log::error(self::LOG_PREFIX . ' ══════════════════════════════════════════');

            // ⚠️ لازم نحافظ على preDropDumpPath عند الفشل ومنمسحوش، عشان يفضل
            // آخر نسخة سليمة من الداتابيز موجودة لحد ما حد يتأكد ويمسحها يدوياً.
            $this->cleanupTempFiles(keepPreDropDump: true);

            return $this->result('failed', $failureMessage);

        } finally {
            try {
                Cache::store(self::CACHE_STORE)->forget(self::LOCK_KEY);
                Log::info(self::LOG_PREFIX . ' تم تحرير قفل عملية الاسترجاع (restore_in_progress)');
            } catch (\Throwable $e) {
                Log::warning(self::LOG_PREFIX . ' تعذر تحرير قفل عملية الاسترجاع: ' . $e->getMessage(), [
                    'backup_id' => $this->backupId,
                ]);
            }
        }
    }

    /**
     * غلاف موحّد لأي خطوة: بيسجل START قبل التنفيذ، وDONE بعد النجاح
     * (مع الوقت المستغرق بالثانية)، وبيبعت تحديث فوري (running/done/failed)
     * لأي مستمع خارجي عبر $onStepUpdate (لو موجود) — ده اللي بيسمح بعرض
     * التقدم لحظياً (streaming) بدل الانتظار للنهاية.
     * أي Exception تطلع من جوه الخطوة بتتسجل كـ failed وبعدين تتنشر لفوق
     * عادي عشان الـ catch الرئيسي في restore() يكمل باقي منطق الفشل.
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
            throw $e; // يتنشر لفوق زي ما هو، الـ catch الرئيسي في restore() هيتعامل معاه
        }

        $this->stepsState[$key] = 'done';
        $elapsed = round(microtime(true) - $stepStartedAt, 2);

        Log::info(self::LOG_PREFIX . " ✔ DONE  step={$key} ({$label})", [
            'backup_id' => $this->backupId,
            'elapsed_seconds' => $elapsed,
        ]);

        $this->emit($key, 'done', $label);
    }

    /** بيبعت تحديث فوري لأي مستمع (مثلاً الـ Controller لعمل streaming) لو موجود. */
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

        Backup::create([
            'filename' => $filename,
            'disk' => $diskName,
            'path' => $filePath,
            'size' => $size,
            'type' => BackupType::Full,
            'status' => BackupStatus::Completed,
        ]);

        Log::info(self::LOG_PREFIX . ' تم إنشاء نسخة الطوارئ بنجاح', [
            'path' => $filePath,
            'size_bytes' => $size,
        ]);
    }

    /**
     * ترجيع جدول backups لحالته الصح بعد نجاح import_db مباشرة.
     *
     * جدول backups جزء من الداتابيز اللي بترستور، فبيترجع بالـ import لحالته
     * وقت أخذ النسخة القديمة اللي إحنا بنسترجعها دلوقتي — يعني ممكن يكون من
     * غير نسخة الطوارئ، وبسجلات قديمة/غير نهائية لنسخ كانت لسه قيد التنفيذ
     * وقتها. هنا بنمسح كل اللي اتستورد ونرجّع الصورة اللي لقطناها في
     * drop_tables بالظبط (raw، من غير أي تحويل)، فيرجع الجدول لحالته الحقيقية
     * قبل ما نلمس أي حاجة.
     */
    protected function restoreBackupsTableSnapshot(): void
    {
        if ($this->backupsTableSnapshot === null) {
            return;
        }

        try {
            DB::table('backups')->truncate();

            if (!empty($this->backupsTableSnapshot)) {
                // insert دفعة واحدة (bulk) لتقليل عدد الاستعلامات؛ القيم هنا
                // خام (raw) من MySQL نفسه، فمفيش أي مشكلة تنسيق تواريخ.
                DB::table('backups')->insert($this->backupsTableSnapshot);
            }

            Log::info(self::LOG_PREFIX . ' تم إرجاع جدول backups لحالته الصح بعد الاستيراد', [
                'rows_count' => count($this->backupsTableSnapshot),
            ]);
        } catch (\Throwable $e) {
            // ده تصحيح تجميلي لجدول backups مش جزء حرج من منطق الاسترجاع نفسه،
            // فمنسيبوش يفشّل عملية الاسترجاع كلها لو حصل أي مشكلة غير متوقعة هنا.
            Log::warning(self::LOG_PREFIX . ' تعذر إرجاع صورة جدول backups بعد الاستيراد: ' . $e->getMessage(), [
                'backup_id' => $this->backupId,
            ]);
        }
    }

    /**
     * جدول jobs بيترجع بالاستيراد لحالته وقت أخذ النسخة القديمة — أي job كانت
     * لسه في الطابور وقتها (منها مثلاً ProcessBackupJob بتاعة الطوارئ اللي
     * إحنا شغلناها قبل شوية) هترجع تظهر وكأنها لسه pending، والـ worker هيحاول
     * ينفذها تاني على بيانات مختلفة تماماً دلوقتي، وده غير آمن ومربك.
     *
     * الحل هنا: بعد نجاح الاستيراد، بنفرّغ جدول jobs بالكامل. أي عمل حقيقي
     * كان لسه في الطابور وقت الاسترجاع اتفوت أصلاً، ومفيش طريقة آمنة نميّز
     * jobs "شرعية" من jobs "أشباح" جايه من لحظة زمنية قديمة، فالتفريغ الكامل
     * هو الأنضف هنا.
     *
     * ملحوظة: مبنلمسش failed_jobs، لأنه مجرد أرشيف تاريخي ورجوعه لحالة قديمة
     * مش بيسبب أي تنفيذ فعلي (عكس jobs اللي الـ worker بيقرا منه فعلياً).
     */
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
            // زي backups، ده تحسين وليس جزء حرج — منفشلش الاسترجاع كله بسببه.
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
            // ملحوظة: منسجلش الباسورد أبداً في اللوج.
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
        $process->setTimeout(300);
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
        $process->setTimeout(600);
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

    protected function cleanupTempFiles(bool $keepPreDropDump = false): void
    {
        if ($this->extractPath && File::exists($this->extractPath)) {
            File::deleteDirectory($this->extractPath);
        }
        if ($this->zipPath && File::exists($this->zipPath)) {
            File::delete($this->zipPath);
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