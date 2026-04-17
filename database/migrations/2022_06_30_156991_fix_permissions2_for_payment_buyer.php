<?php

use App\Helpers\ConstantRoleHelper;
use App\Models\Auth\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class FixPermissions2ForPaymentBuyer extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::table('role_routes')->insert(
            [
                [
                    'route_id' => ConstantRoleHelper::ROUTE_PAYMENT_VIEW_OWN,
                    'role_id' => User::ROLE_BUYER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_PAYMENT_LIST_TOTAL_OWN,
                    'role_id' => User::ROLE_BUYER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_PAYMENT_LIST_OWN,
                    'role_id' => User::ROLE_BUYER,
                ],
            ]
        );
    }
}
