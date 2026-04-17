<?php

use App\Helpers\ConstantRoleHelper;
use App\Models\Auth\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddPermissionsForReturnTaskTable3 extends Migration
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
                    'id' => ConstantRoleHelper::ROUTE_RETURN_TASK_UPDATE_OWN,
                    'group' => 'returnTask',
                    'name' => 'returnTaskUpdateOwn',
                    'action' => 'updateOwn',
                ],
            ]
        );

        DB::table('role_routes')->insert(
            [
                [
                    'route_id' => ConstantRoleHelper::ROUTE_RETURN_TASK_UPDATE,
                    'role_id' => User::ROLE_RECEIVER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_RETURN_TASK_UPDATE_OWN,
                    'role_id' => User::ROLE_RECEIVER,
                ],
            ]
        );
    }
}
