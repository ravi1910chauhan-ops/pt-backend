<?php

use App\Helpers\ConstantRoleHelper;
use App\Models\Auth\User;
use App\Models\Role\RoleRoute;
use Illuminate\Database\Migrations\Migration;

class RemoveBuyerPermissionToCreditCreate extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        RoleRoute::query()->whereIn('route_id',
            [ConstantRoleHelper::ROUTE_CREDIT_CHARGE_VIEW, ConstantRoleHelper::ROUTE_CREDIT_CHARGE_UPDATE])
            ->where('role_id', User::ROLE_BUYER)->delete();
    }
}
