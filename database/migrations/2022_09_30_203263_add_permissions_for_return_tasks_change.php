<?php

use App\Helpers\ConstantRoleHelper;
use App\Models\Auth\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddPermissionsForReturnTasksChange extends Migration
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
                    'id' => ConstantRoleHelper::ROUTE_RETURN_TASK_CHANGE,
                    'group' => 'returnTask',
                    'name' => 'returnTaskChange',
                    'action' => 'update',
                ],
            ]
        );

        DB::table('role_routes')->insert(
            [
                [
                    'route_id' => ConstantRoleHelper::ROUTE_RETURN_TASK_CHANGE,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_RETURN_TASK_CHANGE,
                    'role_id' => User::ROLE_MANAGER,
                ],
            ]
        );
    }
}
