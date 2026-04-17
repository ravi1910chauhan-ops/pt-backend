<?php

use App\Helpers\ConstantRoleHelper;
use App\Models\Auth\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class RemoveTicketHistoryDeleteForBuyer extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::table('role_routes')->where('route_id', ConstantRoleHelper::ROUTE_TICKET_HISTORY_DELETE)
            ->where('role_id', User::ROLE_BUYER)->delete();
    }
}
