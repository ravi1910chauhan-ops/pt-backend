<?php

namespace App\Http\Middleware;

use App\Models\Auth\User;
use App\Models\Role\RoleRoute;
use App\Models\Role\Route;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckPermissions
{
    /**
     * Handle an incoming request.
     *
     * @param Request $request
     * @param Closure $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        /** @var User $user */
        $user = Auth::user();
        $name = $request->route()->getName();
        $route = Route::where('name', $name)->first();

        if ($route && $user && !RoleRoute::where('role_id', $user->role_id)->where('route_id', $route->id)->first()) {
                return response('Forbidden.', 403);
        }
        return $next($request);
    }
}
