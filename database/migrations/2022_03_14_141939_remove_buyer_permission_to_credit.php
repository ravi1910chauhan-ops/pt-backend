<?php

use App\Helpers\ConstantRoleHelper;
use App\Models\Auth\User;
use App\Models\Role\RoleRoute;
use Illuminate\Database\Migrations\Migration;

class RemoveBuyerPermissionToCredit extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        RoleRoute::query()->where('route_id', ConstantRoleHelper::ROUTE_CREDIT_CHARGE_VIEW)
            ->where('role_id', User::ROLE_BUYER)->delete();
    }
}
