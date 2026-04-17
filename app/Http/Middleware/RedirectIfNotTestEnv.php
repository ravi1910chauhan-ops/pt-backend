<?php

namespace App\Http\Middleware;

use Closure;

class RedirectIfNotTestEnv
{
    /**
     * Handle an incoming request.
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if (!in_array(app()->environment(), ['test', 'local', 'dev'])) {
            return abort(403, 'You are not authorized to access this');
        }

        return $next($request);
    }
}
   