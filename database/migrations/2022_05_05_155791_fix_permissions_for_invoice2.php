<?php

use App\Helpers\ConstantRoleHelper;
use App\Models\Auth\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class FixPermissionsForInvoice2 extends Migration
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
                    'id' => ConstantRoleHelper::ROUTE_INVOICE_EXPORT_PDF,
                    'group' => 'invoice',
                    'name' => 'exportInvoicePdf',
                    'action' => 'list',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_PAYMENT_EXPORT_PDF,
                    'group' => 'payment',
                    'name' => 'exportPayment',
                    'action' => 'list',
                ],
            ]
        );

        DB::table('role_routes')->insert(
            [
                [
                    'route_id' => ConstantRoleHelper::ROUTE_INVOICE_EXPORT_PDF,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_INVOICE_EXPORT_PDF,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_PAYMENT_EXPORT_PDF,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_PAYMENT_EXPORT_PDF,
                    'role_id' => User::ROLE_MANAGER,
                ],
            ]
        );
    }
}
