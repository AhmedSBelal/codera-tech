<?php

namespace App\Providers;

use App\Models\GroupSchedule;
use App\Models\Lecture;
use App\Models\User;
use App\Observers\GroupScheduleObserver;
use App\Observers\LectureObserver;
use App\Observers\UserObserver;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton('icons.sprite', function () {
            $file = public_path('icons/sprite.svg');
            return asset('icons/sprite.svg') . '?v=' . (is_file($file) ? filemtime($file) : 0);
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        User::observe(UserObserver::class);
        GroupSchedule::observe(GroupScheduleObserver::class);
        Lecture::observe(LectureObserver::class);
        //  if (config('app.env') === 'local' || config('app.env') === 'development') {
        //     URL::forceScheme('https');
        // }
    }
}
