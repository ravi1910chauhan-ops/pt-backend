<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class RefreshToken
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        $token = Auth::user()->token();
        if ($token) {
            $token->expires_at = time() + config('auth.passport.tokens_expire_in_minutes') * 60;
            $token->save();
        }
        return $next($request);
    }
}
