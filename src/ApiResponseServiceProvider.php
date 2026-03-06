<?php

namespace Yared\ApiResponse;

use Illuminate\Support\ServiceProvider;
use Yared\ApiResponse\Helpers\ResponseFormatter;

class ApiResponseServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->singleton('api-response', function () {
            return new ResponseFormatter();
        });

        $this->mergeConfigFrom(
            __DIR__.'/../config/api-response.php',
            'api-response'
        );
    }

    public function boot()
    {
        $this->publishes([
            __DIR__.'/../config/api-response.php' => config_path('api-response.php'),
        ], 'api-response-config');
    }
}
