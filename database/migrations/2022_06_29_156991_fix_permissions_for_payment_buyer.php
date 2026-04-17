<?php

use App\Helpers\ConstantRoleHelper;
use App\Models\Auth\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class FixPermissionsForPaymentBuyer extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $routes = [
            [
                'route_id' => ConstantRoleHelper::ROUTE_PAYMENT_VIEW_OWN,
                'role_id' => User::ROLE_BUYER,
            ],
            [
                'route_id' => ConstantRoleHelper::ROUTE_PAYMENT_UPDATE,
                'role_id' => User::ROLE_BUYER,
            ],
            [
                'route_id' => ConstantRoleHelper::ROUTE_PAYMENT_VIEW,
                'role_id' => User::ROLE_BUYER,
            ],
            [
                'route_id' => ConstantRoleHelper::ROUTE_CREDIT_CHARGE_DELETE,
                'role_id' => User::ROLE_BUYER,
            ],
            [
                'route_id' => ConstantRoleHelper::ROUTE_CREDIT_CHARGE_VIEW,
                'role_id' => User::ROLE_BUYER,
            ],
            [
                'route_id' => ConstantRoleHelper::ROUTE_PAYMENT_CHANGE,
                'role_id' => User::ROLE_BUYER,
            ],
            [
                'route_id' => ConstantRoleHelper::ROUTE_PAYMENT_CHANGE_ORDER,
                'role_id' => User::ROLE_BUYER,
            ],
            [
                'route_id' => ConstantRoleHelper::ROUTE_PAYMENT_CHANGE_ORDER_ALL,
                'role_id' => User::ROLE_BUYER,
            ],
            [
                'route_id' => ConstantRoleHelper::ROUTE_PAYMENT_CHANGE_BULK,
                'role_id' => User::ROLE_BUYER,
            ],
            [
                'route_id' => ConstantRoleHelper::ROUTE_PAYMENT_LIST_OWN,
                'role_id' => User::ROLE_BUYER,
            ],
            [
                'route_id' => ConstantRoleHelper::ROUTE_PAYMENT_LIST_TOTAL_OWN,
                'role_id' => User::ROLE_BUYER,
            ],
        ];
        foreach ($routes as $route) {
            DB::table('role_routes')->where('route_id', $route['route_id'])
                ->where('role_id', $route['role_id'])->delete();
        }
    }
}
