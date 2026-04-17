<?php

use App\Helpers\ConstantRoleHelper;
use App\Models\Auth\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use App\Helpers\PermissionHelper;

class AddPermissions6ForTicket extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        PermissionHelper::removeRoutes([
            ConstantRoleHelper::ROUTE_TICKET_HISTORY_LIST
        ]);
        DB::table('routes')->insert(
            [
                [
                    'id' => ConstantRoleHelper::ROUTE_TICKET_HISTORY_LIST,
                    'group' => 'ticketHistory',
                    'name' => 'ticketHistoryList',
                    'action' => 'list',
                ],
            ]
        );

        DB::table('role_routes')->insert(
            [
                [
                    'route_id' => ConstantRoleHelper::ROUTE_TICKET_HISTORY_LIST,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_TICKET_HISTORY_LIST,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_TICKET_HISTORY_LIST,
                    'role_id' => User::ROLE_BUYER,
                ],
            ]
        );
    }
}
