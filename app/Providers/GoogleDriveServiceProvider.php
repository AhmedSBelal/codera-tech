<?php

namespace App\Providers;

use Google\Client;
use Google\Service\Drive;
use Illuminate\Filesystem\FilesystemAdapter as LaravelFilesystemAdapter;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\ServiceProvider;
use League\Flysystem\Filesystem;
use Masbug\Flysystem\GoogleDriveAdapter;

class GoogleDriveServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        Storage::extend('google', function ($app, $config) {
            $client = new Client();
            $client->setClientId($config['clientId']);
            $client->setClientSecret($config['clientSecret']);
            $client->refreshToken($config['refreshToken']);

            $service = new Drive($client);
            $adapter = new GoogleDriveAdapter($service, $config['folderId'] ?? null);

            // ✅ الخطوة اللي كانت ناقصة: لف الـ adapter في League Filesystem
            $driver = new Filesystem($adapter, $config);

            // ✅ وبعدين لف الـ League Filesystem في Laravel's own FilesystemAdapter
            //    عشان تاخد files(), download(), size(), delete(), get()...
            return new LaravelFilesystemAdapter($driver, $adapter, $config);
        });
    }
}
