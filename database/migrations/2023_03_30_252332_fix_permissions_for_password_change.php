<?php

use App\Helpers\ConstantRoleHelper;
use App\Models\Auth\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use App\Helpers\PermissionHelper;

class FixPermissionsForPasswordChange extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        PermissionHelper::removeRoutes([
            ConstantRoleHelper::ROUTE_USER_PASSWORD_CHANGE
        ]);
        DB::table('routes')->insertOrIgnore(
            [
                [
                    'id' => ConstantRoleHelper::ROUTE_USER_PASSWORD_CHANGE,
                    'group' => 'user',
                    'name' => 'updateUserPassword',
                    'action' => 'update',
                ]
            ]
        );

        DB::table('role_routes')->insert(
            [
                [
                    'route_id' => ConstantRoleHelper::ROUTE_USER_PASSWORD_CHANGE,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_USER_PASSWORD_CHANGE,
                    'role_id' => User::ROLE_MANAGER,
                ],
            ]
        );
    }
}
