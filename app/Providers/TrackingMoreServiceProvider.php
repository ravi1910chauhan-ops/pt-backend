<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\TrackingMore\TrackingMore;

class TrackingMoreServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->singleton(TrackingMore::class, function () {
            return new TrackingMore(config('tracking'));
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
