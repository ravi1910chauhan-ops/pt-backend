<?php

use App\Helpers\ConstantRoleHelper;
use App\Models\Auth\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use App\Helpers\PermissionHelper;

class AddPermissionsForTicket extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        PermissionHelper::removeRoutes([
            ConstantRoleHelper::ROUTE_TICKET_CREATE,
            ConstantRoleHelper::ROUTE_TICKET_LIST,
            ConstantRoleHelper::ROUTE_TICKET_VIEW,
            ConstantRoleHelper::ROUTE_TICKET_DELETE,
            ConstantRoleHelper::ROUTE_TICKET_TYPE_CREATE,
            ConstantRoleHelper::ROUTE_TICKET_TYPE_LIST,
            ConstantRoleHelper::ROUTE_TICKET_TYPE_DELETE,
        ]);
        DB::table('routes')->insert(
            [
                [
                    'id' => ConstantRoleHelper::ROUTE_TICKET_CREATE,
                    'group' => 'ticket',
                    'name' => 'createTicket',
                    'action' => 'create',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_TICKET_LIST,
                    'group' => 'ticket',
                    'name' => 'listTicket',
                    'action' => 'list',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_TICKET_VIEW,
                    'group' => 'ticket',
                    'name' => 'viewTicket',
                    'action' => 'view',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_TICKET_DELETE,
                    'group' => 'ticket',
                    'name' => 'deleteTicket',
                    'action' => 'delete',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_TICKET_TYPE_CREATE,
                    'group' => 'ticket',
                    'name' => 'createTicketType',
                    'action' => 'create',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_TICKET_TYPE_LIST,
                    'group' => 'ticket',
                    'name' => 'listTicketType',
                    'action' => 'list',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_TICKET_TYPE_DELETE,
                    'group' => 'ticket',
                    'name' => 'deleteTicketType',
                    'action' => 'delete',
                ],
            ]
        );

        DB::table('role_routes')->insert(
            [
                [
                    'route_id' => ConstantRoleHelper::ROUTE_TICKET_CREATE,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_TICKET_LIST,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_TICKET_VIEW,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_TICKET_DELETE,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_TICKET_TYPE_CREATE,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_TICKET_TYPE_LIST,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_TICKET_TYPE_DELETE,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_TICKET_CREATE,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_TICKET_LIST,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_TICKET_VIEW,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_TICKET_DELETE,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_TICKET_TYPE_CREATE,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_TICKET_TYPE_LIST,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_TICKET_TYPE_DELETE,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_TICKET_CREATE,
                    'role_id' => User::ROLE_BUYER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_TICKET_LIST,
                    'role_id' => User::ROLE_BUYER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_TICKET_VIEW,
                    'role_id' => User::ROLE_BUYER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_TICKET_DELETE,
                    'role_id' => User::ROLE_BUYER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_TICKET_TYPE_CREATE,
                    'role_id' => User::ROLE_BUYER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_TICKET_TYPE_LIST,
                    'role_id' => User::ROLE_BUYER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_TICKET_TYPE_DELETE,
                    'role_id' => User::ROLE_BUYER,
                ],
            ]
        );
    }
}
