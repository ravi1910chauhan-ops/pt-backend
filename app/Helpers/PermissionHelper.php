<?php

namespace App\Helpers;

use App\Models\Role\RoleRoute;
use App\Models\Role\Route;

class PermissionHelper
{
    /**
     * @param array $data
     * @return void
     */
    public static function removeRoutes(array $data): void
    {
        foreach ($data as $value) {
            RoleRoute::query()->where('route_id', $value)->delete();
            Route::query()->where('id', $value)->delete();
        }
    }
}
