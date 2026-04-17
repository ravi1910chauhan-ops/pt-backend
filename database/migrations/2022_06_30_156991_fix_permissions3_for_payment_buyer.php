<?php

use App\Helpers\ConstantRoleHelper;
use App\Models\Auth\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use App\Helpers\PermissionHelper;

class FixPermissions3ForPaymentBuyer extends Migration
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
                'route_id' => ConstantRoleHelper::ROUTE_PAYMENT_BALANCE,
                'role_id' => User::ROLE_BUYER,
            ],
        ];
        foreach ($routes as $route) {
            DB::table('role_routes')->where('route_id', $route['route_id'])
                ->where('role_id', $route['role_id'])->delete();
        }
        PermissionHelper::removeRoutes([
            ConstantRoleHelper::ROUTE_PAYMENT_BALANCE_OWN
        ]);
        DB::table('routes')->insert(
            [
                [
                    'id' => ConstantRoleHelper::ROUTE_PAYMENT_BALANCE_OWN,
                    'group' => 'payment',
                    'name' => 'balancePaymentOwn',
                    'action' => 'viewOwn',
                ],
            ]
        );

        DB::table('role_routes')->insert(
            [
                [
                    'route_id' => ConstantRoleHelper::ROUTE_PAYMENT_BALANCE_OWN,
                    'role_id' => User::ROLE_BUYER,
                ],
            ]
        );
    }
}
