<?php

use Google\Client;
use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

Route::group(
    [
        'prefix' => LaravelLocalization::setLocale(),
         'middleware' => ['localize', 'localeSessionRedirect', 'localizationRedirect', 'localeViewPath'], 
    ],
    function () {
        /** ADD ALL LOCALIZED ROUTES INSIDE THIS GROUP **/
        Route::get('/', function () {
            return view('welcome');
            // return "here";
        })->name('home');
    }
);

Route::get('/test', function () {
    return view('test');
});

Route::get('/google/authorize', function () {
    $client = new Client;

    $client->setClientId(env('GOOGLE_DRIVE_CLIENT_ID'));
    $client->setClientSecret(env('GOOGLE_DRIVE_CLIENT_SECRET'));
    $client->setRedirectUri('http://localhost:8000/google/callback');

    $client->addScope('https://www.googleapis.com/auth/drive');
    $client->setAccessType('offline');
    $client->setPrompt('consent');

    return redirect()->away($client->createAuthUrl());
});

Route::get('/google/callback', function () {
    $client = new Client;

    $client->setClientId(env('GOOGLE_DRIVE_CLIENT_ID'));
    $client->setClientSecret(env('GOOGLE_DRIVE_CLIENT_SECRET'));
    $client->setRedirectUri('http://localhost:8000/google/callback');

    $token = $client->fetchAccessTokenWithAuthCode(
        request('code')
    );

    dd($token);
});
