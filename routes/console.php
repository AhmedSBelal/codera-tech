<?php

use App\Console\Commands\MarkOverdueInstallments;
use App\Http\Controllers\BackupController;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');


Schedule::command(MarkOverdueInstallments::class)
    ->dailyAt('00:05')
    ->withoutOverlapping();

Schedule::call(function () {
    Artisan::queue('backup:clean');
})->daily()->at('01:30')->name('backup-clean-queue')->withoutOverlapping();


Schedule::call(function () {
    (new BackupController())->create();
})
    ->daily()
    ->at('02:00')
    ->name('backup-run-queue')
    ->withoutOverlapping();