<?php

use App\Helpers\ConstantRoleHelper;
use App\Models\Auth\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddPermissionsForUserChange extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::table('routes')->insert(
            [
                [
                    'id' => ConstantRoleHelper::ROUTE_DELETE_USER_PROFILE,
                    'group' => 'user',
                    'name' => 'deleteUser',
                    'action' => 'delete',
                ],
            ]
        );

        DB::table('role_routes')->insert(
            [
                [
                    'route_id' => ConstantRoleHelper::ROUTE_DELETE_USER_PROFILE,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_DELETE_USER_PROFILE,
                    'role_id' => User::ROLE_MANAGER,
                ],
            ]
        );
    }
}
