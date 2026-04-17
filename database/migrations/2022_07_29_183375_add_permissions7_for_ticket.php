<?php

use App\Helpers\ConstantRoleHelper;
use App\Models\Auth\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use App\Helpers\PermissionHelper;

class AddPermissions7ForTicket extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        PermissionHelper::removeRoutes([
            ConstantRoleHelper::ROUTE_TICKET_HISTORY_CREATE,
            ConstantRoleHelper::ROUTE_TICKET_HISTORY_UPDATE,
            ConstantRoleHelper::ROUTE_TICKET_HISTORY_DELETE,
        ]);
        DB::table('routes')->insert(
            [
                [
                    'id' => ConstantRoleHelper::ROUTE_TICKET_HISTORY_CREATE,
                    'group' => 'ticketHistory',
                    'name' => 'ticketHistoryCreate',
                    'action' => 'create',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_TICKET_HISTORY_UPDATE,
                    'group' => 'ticketHistory',
                    'name' => 'ticketHistoryUpdate',
                    'action' => 'update',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_TICKET_HISTORY_DELETE,
                    'group' => 'ticketHistory',
                    'name' => 'ticketHistoryDelete',
                    'action' => 'delete',
                ],
            ]
        );

        DB::table('role_routes')->insert(
            [
                [
                    'route_id' => ConstantRoleHelper::ROUTE_TICKET_HISTORY_CREATE,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_TICKET_HISTORY_CREATE,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_TICKET_HISTORY_CREATE,
                    'role_id' => User::ROLE_BUYER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_TICKET_HISTORY_UPDATE,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_TICKET_HISTORY_UPDATE,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_TICKET_HISTORY_UPDATE,
                    'role_id' => User::ROLE_BUYER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_TICKET_HISTORY_DELETE,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_TICKET_HISTORY_DELETE,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_TICKET_HISTORY_DELETE,
                    'role_id' => User::ROLE_BUYER,
                ],
            ]
        );
    }
}
