<?php

use App\Helpers\ConstantRoleHelper;
use App\Models\Auth\User;
use Illuminate\Database\Migrations\Migration;

class AddBuyerPaymentPermissions extends Migration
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
                    'route_id' => ConstantRoleHelper::ROUTE_PAYMENT_CREATE,
                    'role_id' => User::ROLE_BUYER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_PAYMENT_BALANCE,
                    'role_id' => User::ROLE_BUYER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_PAYMENT_VIEW,
                    'role_id' => User::ROLE_BUYER,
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
        //
    }
}
