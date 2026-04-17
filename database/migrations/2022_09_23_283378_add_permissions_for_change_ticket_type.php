<?php

use App\Helpers\ConstantRoleHelper;
use App\Models\Auth\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use App\Helpers\PermissionHelper;

class AddPermissionsForChangeTicketType extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        PermissionHelper::removeRoutes([
            ConstantRoleHelper::ROUTE_TICKET_TYPE_UPDATE
        ]);
        DB::table('routes')->insert(
            [
                [
                    'id' => ConstantRoleHelper::ROUTE_TICKET_TYPE_UPDATE,
                    'group' => 'ticket',
                    'name' => 'changeTicketType',
                    'action' => 'update',
                ],
            ]
        );
        
        DB::table('role_routes')->insert(
            [
                [
                    'route_id' => ConstantRoleHelper::ROUTE_TICKET_TYPE_UPDATE,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_TICKET_TYPE_UPDATE,
                    'role_id' => User::ROLE_MANAGER,
                ]
            ]
        );
    }
}
