<?php

use App\Helpers\ConstantRoleHelper;
use App\Models\Auth\User;
use App\Models\Role\RoleRoute;
use Illuminate\Database\Migrations\Migration;

class RemoveBuyerPermissionsForTicketType extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        RoleRoute::query()->whereIn(
            'route_id',
            [ConstantRoleHelper::ROUTE_TICKET_TYPE_CREATE, ConstantRoleHelper::ROUTE_TICKET_TYPE_DELETE]
        )->where('role_id', User::ROLE_BUYER)->delete();
    }
}
