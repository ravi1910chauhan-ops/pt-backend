<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\Queue\SqsService;

class SqsServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->singleton(SqsService::class, function () {
            return new SqsService(config('sqs'));
        });
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        //
    }
}
