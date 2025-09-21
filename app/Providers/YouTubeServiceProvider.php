<?php

namespace App\Providers;

use Google_Client;
use Google_Service_YouTube;
use Illuminate\Support\ServiceProvider;

class YouTubeServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->singleton(Google_Client::class, function ($app) {
            $client = new Google_Client();
            $client->setClientId(config('services.youtube.client_id'));
            $client->setClientSecret(config('services.youtube.client_secret'));
            $client->setRedirectUri(config('services.youtube.redirect_uri'));
            $client->setDeveloperKey(config('services.youtube.api_key'));
            $client->setScopes([
                'https://www.googleapis.com/auth/youtube',
                'https://www.googleapis.com/auth/youtube.force-ssl',
            ]);
            $client->setAccessType('offline');
            $client->setPrompt('consent');
            $client->setApprovalPrompt('force');

            return $client;
        });

        $this->app->singleton(Google_Service_YouTube::class, function ($app) {
            return new Google_Service_YouTube($app->make(Google_Client::class));
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
