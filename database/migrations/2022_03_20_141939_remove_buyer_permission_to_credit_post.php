<?php

use App\Helpers\ConstantRoleHelper;
use App\Models\Auth\User;
use App\Models\Role\RoleRoute;
use Illuminate\Database\Migrations\Migration;

class RemoveBuyerPermissionToCreditPost extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        RoleRoute::query()->whereIn('route_id',
            [ConstantRoleHelper::ROUTE_CREDIT_CHARGE_CREATE, ConstantRoleHelper::ROUTE_PAYMENT_CREATE])
            ->where('role_id', User::ROLE_BUYER)->delete();
    }
}
