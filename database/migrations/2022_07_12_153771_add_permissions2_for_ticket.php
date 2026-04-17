<?php

use App\Helpers\ConstantRoleHelper;
use App\Models\Auth\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use App\Helpers\PermissionHelper;

class AddPermissions2ForTicket extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        /*PermissionHelper::removeRoutes([
            ConstantRoleHelper::ROUTE_TICKET_FILES_LIST,
            ConstantRoleHelper::ROUTE_TICKET_FILES_LIST_OWN
        ]);*/
        DB::table('routes')->insert(
            [
                [
                    'id' => ConstantRoleHelper::ROUTE_TICKET_FILES_LIST,
                    'group' => 'ticket',
                    'name' => 'listTicketFiles',
                    'action' => 'list',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_TICKET_FILES_LIST_OWN,
                    'group' => 'ticket',
                    'name' => 'listTicketFilesOwn',
                    'action' => 'listOwn',
                ],
            ]
        );

        DB::table('role_routes')->insert(
            [
                [
                    'route_id' => ConstantRoleHelper::ROUTE_TICKET_FILES_LIST,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_TICKET_FILES_LIST,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_TICKET_FILES_LIST,
                    'role_id' => User::ROLE_BUYER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_TICKET_FILES_LIST_OWN,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_TICKET_FILES_LIST_OWN,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_TICKET_FILES_LIST_OWN,
                    'role_id' => User::ROLE_BUYER,
                ],
            ]
        );
    }
}
