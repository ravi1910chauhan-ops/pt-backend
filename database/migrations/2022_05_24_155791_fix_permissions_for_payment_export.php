<?php

use App\Helpers\ConstantRoleHelper;
use App\Models\Auth\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class FixPermissionsForPaymentExport extends Migration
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
                    'id' => ConstantRoleHelper::ROUTE_PAYMENT_EXPORT_OWN,
                    'group' => 'payment',
                    'name' => 'listPaymentExportOwn',
                    'action' => 'listOwn',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_RECEIVING_EXPORT_OWN,
                    'group' => 'receiving',
                    'name' => 'listReceivingExportOwn',
                    'action' => 'listOwn',
                ],
            ]
        );

        DB::table('role_routes')->insert(
            [
                [
                    'route_id' => ConstantRoleHelper::ROUTE_PAYMENT_EXPORT_OWN,
                    'role_id' => User::ROLE_BUYER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_RECEIVING_EXPORT,
                    'role_id' => User::ROLE_BUYER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_RECEIVING_EXPORT_OWN,
                    'role_id' => User::ROLE_BUYER,
                ],
            ]
        );
    }
}
