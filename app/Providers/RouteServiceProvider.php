<?php

namespace App\Providers;

use App\Models\Auth\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * This namespace is applied to your controller routes.
     *
     * In addition, it is set as the URL generator's root namespace.
     *
     * @var string
     */
    protected $namespace = 'App\Http\Controllers';

    /**
     * Define your route model bindings, pattern filters, etc.
     *
     * @return void
     */
    public function boot()
    {
        $this->configureRateLimiting();
        parent::boot();
    }

    /**
     * Define the routes for the application.
     *
     * @return void
     */
    public function map()
    {
        $this->mapApiRoutes();

        $this->mapWebRoutes();

        //
    }

    /**
     * Define the "web" routes for the application.
     *
     * These routes all receive session state, CSRF protection, etc.
     *
     * @return void
     */
    protected function mapWebRoutes()
    {
        Route::middleware('web')
            ->namespace($this->namespace)
            ->group(base_path('routes/web.php'));
    }

    /**
     * Define the "api" routes for the application.
     *
     * These routes are typically stateless.
     *
     * @return void
     */
    protected function mapApiRoutes()
    {
        Route::prefix(config('api.prefix'))
            ->middleware('api')
            ->group(base_path('routes/api.php'));
    }

    protected function configureRateLimiting()
    {
        RateLimiter::for('sendCode', function (Request $request) {
            /** @var User $user */
            $user = Auth::user();
            if (!$user) {
                $value = $request->get('method') == 'phone' ? $request->get('phone') : $request->get('email');
            } else {
                $value = $user->profile->cell_phone;
            }

            if (Config('app.env') === 'testing') {
                return Limit::none();
            }
            return Limit::perMinutes(
                (int)Config('app.limitForSendCodeInMinutes'),
                (int)Config('app.limitForSendCode')
            )->by($value);
        });
        RateLimiter::for('createTrackingNumber', function (Request $request) {
            $user = Auth::user();
            if (Config('app.env') === 'testing') {
                return Limit::none();
            }
            return Limit::perMinute((int)Config('app.trackingMoreLimitRequestsInMinute'))->by($user->uid);
        });
    }
}
