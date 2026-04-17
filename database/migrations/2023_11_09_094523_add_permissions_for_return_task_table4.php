<?php

use App\Helpers\ConstantRoleHelper;
use App\Models\Auth\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddPermissionsForReturnTaskTable4 extends Migration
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
                    'id' => ConstantRoleHelper::ROUTE_RETURN_TASK_DELETE_OWN,
                    'group' => 'returnTask',
                    'name' => 'returnTaskDeleteOwn',
                    'action' => 'deleteOwn',
                ],
            ]
        );

        DB::table('role_routes')->insert(
            [
                [
                    'route_id' => ConstantRoleHelper::ROUTE_RETURN_TASK_DELETE,
                    'role_id' => User::ROLE_RECEIVER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_RETURN_TASK_DELETE_OWN,
                    'role_id' => User::ROLE_RECEIVER,
                ],
            ]
        );
    }
}
