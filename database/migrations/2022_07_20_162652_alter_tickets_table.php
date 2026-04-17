<?php

use App\Helpers\ConstantRoleHelper;
use App\Models\Auth\User;
use App\Models\Ticket\Ticket;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Helpers\PermissionHelper;

class AlterTicketsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->tinyInteger('status')->default(Ticket::STATUS_ACTIVE);
        });
        PermissionHelper::removeRoutes([
            ConstantRoleHelper::ROUTE_TICKET_CHANGE_STATUS
        ]);
        DB::table('routes')->insert(
            [
                [
                    'id' => ConstantRoleHelper::ROUTE_TICKET_CHANGE_STATUS,
                    'group' => 'ticket',
                    'name' => 'changeTicketStatus',
                    'action' => 'view',
                ]
            ]
        );

        DB::table('role_routes')->insert(
            [
                [
                    'route_id' => ConstantRoleHelper::ROUTE_TICKET_CHANGE_STATUS,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_TICKET_CHANGE_STATUS,
                    'role_id' => User::ROLE_MANAGER,
                ],
            ]
        );
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tickets', function($table) {
            $table->dropColumn('status');
        });
    }
}
