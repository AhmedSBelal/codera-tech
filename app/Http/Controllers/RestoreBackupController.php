<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;

class RestoreBackupController extends Controller
{
    public function restore(Request $request)
    {
        $request->validate(['path' => 'required|string']);
        $path = $request->input('path');

        // Safety net: خد باك أب من الوضع الحالي الأول
        Artisan::call('backup:run');

        try {
            $this->performRestore($path);

            return back()->with('success', __('dashboard.backups.controller.restored'));
        } catch (\Throwable $e) {
            report($e);

            return back()->with('error', __('dashboard.backups.controller.restore_failed'));
        }
    }

    protected function performRestore(string $remotePath): void
    {
        $disk = Storage::disk('google');
        $tempDir = storage_path('app/restore-temp-'.time());
        mkdir($tempDir, 0755, true);

        $zipLocalPath = $tempDir.'/backup.zip';
        file_put_contents($zipLocalPath, $disk->get($remotePath));

        $zip = new \ZipArchive;
        $zip->open($zipLocalPath);
        $zip->extractTo($tempDir);
        $zip->close();

        // 1) استرجاع الداتابيز
        $sqlFiles = glob($tempDir.'/db-dumps/*.sql');
        if (! empty($sqlFiles)) {
            $dbConfig = config('database.connections.mysql');
            $process = new \Symfony\Component\Process\Process([
                'mysql',
                '-u'.$dbConfig['username'],
                '-p'.$dbConfig['password'],
                $dbConfig['database'],
            ]);
            $process->setInput(file_get_contents($sqlFiles[0]));
            $process->setTimeout(600);
            $process->mustRun();
        }

        // 2) استرجاع الملفات والصور
        $extractedFilesPath = $tempDir.'/'.str_replace(base_path().'/', '', storage_path('app/public'));
        if (is_dir($extractedFilesPath)) {
            \Illuminate\Support\Facades\File::copyDirectory($extractedFilesPath, storage_path('app/public'));
        }

        // 3) تنظيف
        \Illuminate\Support\Facades\File::deleteDirectory($tempDir);
    }
}
