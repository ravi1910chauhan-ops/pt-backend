<?php

use App\Helpers\ConstantRoleHelper;
use App\Models\Auth\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddPermissionsForCreditChargeExport extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::table('routes')->insert(
            [
                [
                    'id' => ConstantRoleHelper::ROUTE_CREDIT_CHARGE_EXPORT,
                    'group' => 'creditCharge',
                    'name' => 'exportCreditCharge',
                    'action' => 'list',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_CREDIT_CHARGE_EXPORT_OWN,
                    'group' => 'creditCharge',
                    'name' => 'exportCreditChargeOwn',
                    'action' => 'listOwn',
                ],
            ]
        );

        DB::table('role_routes')->insert(
            [
                [
                    'route_id' => ConstantRoleHelper::ROUTE_CREDIT_CHARGE_EXPORT,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_CREDIT_CHARGE_EXPORT,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_CREDIT_CHARGE_EXPORT,
                    'role_id' => User::ROLE_BUYER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_CREDIT_CHARGE_EXPORT_OWN,
                    'role_id' => User::ROLE_BUYER,
                ],
            ]
        );
    }
}
