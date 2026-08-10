<?php

namespace Jankado\SecureID\Laravel;

use Illuminate\Support\ServiceProvider;
use Jankado\SecureID\SecureIDClient;

class SecureIDServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->mergeConfigFrom(__DIR__.'/../config/secureid.php', 'secureid');

        $this->app->singleton('secureid', function ($app) {
            $config = $app->make('config')->get('secureid');
            return new SecureIDClient(
                $config['api_key'],
                $config['sandbox'],
                $config['base_url']
            );
        });
    }

    public function boot()
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/secureid.php' => config_path('secureid.php'),
            ], 'secureid-config');
        }
    }
}
