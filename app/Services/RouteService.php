<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Role\Role;
use App\Models\Role\RoleRoute;
use App\Models\Role\Route;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Class RouteService
 *
 * @package App\Services
 */
class RouteService
{
    /**
     * @param array  $roleNames
     * @param string $routeName
     */
    public function create(array $roleNames, string $routeName)
    {
        DB::transaction(function () use ($roleNames, $routeName) {
            $route = Route::query()->create([
                'name'     => $routeName,
            ]);

            $roles = Role::query()->whereIn('name', $roleNames)->get();

            if ($roles->isNotEmpty()) {
                $roleRoutes = $this->prepareRoleRoutes($route, $roles);

                RoleRoute::query()->insert($roleRoutes);
            }
        });
    }

    /**
     * @param Route      $route
     * @param Collection $roles
     *
     * @return array
     */
    private function prepareRoleRoutes(Route $route, Collection $roles): array
    {
        $roleRoutes = [];

        foreach ($roles as $role) {
            $roleRoutes[] = [
                'role_id'  => $role->id,
                'route_id' => $route->id,
            ];
        }

        return $roleRoutes;
    }
}
