<?php

use App\Helpers\ConstantRoleHelper;
use App\Models\Auth\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddPermissionsForReturnTasksTicket extends Migration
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
                    'id' => ConstantRoleHelper::ROUTE_RETURN_TASK_TICKET,
                    'group' => 'returnTask',
                    'name' => 'returnTaskCreateTicket',
                    'action' => 'update',
                ],
            ]
        );

        DB::table('role_routes')->insert(
            [
                [
                    'route_id' => ConstantRoleHelper::ROUTE_RETURN_TASK_TICKET,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_RETURN_TASK_TICKET,
                    'role_id' => User::ROLE_MANAGER,
                ],
            ]
        );
    }
}
