<?php

declare(strict_types=1);

namespace App\Services\Permissions;

use Illuminate\Support\Facades\DB;
use App\Models\Auth\User;

/**
 * Class RoleService
 *
 * @package App\Services
 */
class RoleService
{
    /**
     * @param User $user
     * @param string $route
     * @return bool
     */
    public function isOwnPermission(User $user, string $route): bool
    {
        $result = null;
        $route = DB::table('routes')->where('name', '=', $route . 'Own')->first();
        if ($route) {
            $result = DB::table('role_routes')
                ->where('role_id', '=', $user->role_id)
                ->where('route_id', '=', $route->id)->first();
        }
        return $result !== null;
    }
}
