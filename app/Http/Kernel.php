<?php

namespace App\Http;

use App\Http\Middleware\LogActions;
use Illuminate\Foundation\Http\Kernel as HttpKernel;

class Kernel extends HttpKernel
{
    /**
     * The application's global HTTP middleware stack.
     *
     * These middleware are run during every request to your application.
     *
     * @var array
     */
    protected $middleware = [
        \App\Http\Middleware\TrustProxies::class,
        \App\Http\Middleware\CheckForMaintenanceMode::class,
        \Illuminate\Foundation\Http\Middleware\ValidatePostSize::class,
        \Illuminatech\MultipartMiddleware\MultipartFormDataParser::class,
        \App\Http\Middleware\TrimStrings::class,
        \Illuminate\Foundation\Http\Middleware\ConvertEmptyStringsToNull::class,
        \Fruitcake\Cors\HandleCors::class
    ];

    /**
     * @var string[]
     */
    protected $middlewarePriority = [
        \App\Http\Middleware\AcceptJson::class,
        \App\Http\Middleware\Authenticate::class,
        \App\Http\Middleware\CheckPermissions::class,
        \Illuminate\Routing\Middleware\SubstituteBindings::class,
    ];

    /**
     * The application's route middleware groups.
     *
     * @var array
     */
    protected $middlewareGroups = [
        'web' => [
            \App\Http\Middleware\EncryptCookies::class,
            \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
            \Illuminate\Session\Middleware\StartSession::class,
            // \Illuminate\Session\Middleware\AuthenticateSession::class,
            \Illuminate\View\Middleware\ShareErrorsFromSession::class,
            \App\Http\Middleware\VerifyCsrfToken::class,
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
        ],

        'api' => [
            'throttle:500,1',
            'bindings',
            'json.accept',
        ],

        'api.authorised.group' => [
            'auth:api',
            'verified',
            'refreshToken',
            'checkPermissions',
            'convertStringBooleans',
            'decodeUrls',
        ]
    ];

    /**
     * The application's route middleware.
     *
     * These middleware may be assigned to groups or used individually.
     *
     * @var array
     */
    protected $routeMiddleware = [
        'auth' => \App\Http\Middleware\Authenticate::class,
        'auth.basic' => \Illuminate\Auth\Middleware\AuthenticateWithBasicAuth::class,
        'bindings' => \Illuminate\Routing\Middleware\SubstituteBindings::class,
        'cache.headers' => \Illuminate\Http\Middleware\SetCacheHeaders::class,
        'can' => \Illuminate\Auth\Middleware\Authorize::class,
        'guest' => \App\Http\Middleware\RedirectIfAuthenticated::class,
        'password.confirm' => \Illuminate\Auth\Middleware\RequirePassword::class,
        'signed' => \Illuminate\Routing\Middleware\ValidateSignature::class,
        'throttle' => \Illuminate\Routing\Middleware\ThrottleRequests::class,
        'verified' => \Illuminate\Auth\Middleware\EnsureEmailIsVerified::class,
        'json.accept' => \App\Http\Middleware\AcceptJson::class,
        'json.formatter' => \App\Http\Middleware\JsonResponseFormatter::class,
        'refreshToken' => \App\Http\Middleware\RefreshToken::class,
        'checkPermissions' => \App\Http\Middleware\CheckPermissions::class,
        'convertStringBooleans' => \App\Http\Middleware\ConvertStringBooleans::class,
        'decodeUrls' => \App\Http\Middleware\DecodeUrls::class,
        'cors' => \App\Http\Middleware\Cors::class,
        'test-env' => \App\Http\Middleware\RedirectIfNotTestEnv::class,
        'logActions' => LogActions::class,
    ];
}
