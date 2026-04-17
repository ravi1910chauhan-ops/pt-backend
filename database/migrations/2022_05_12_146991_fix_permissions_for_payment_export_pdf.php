<?php

use App\Helpers\ConstantRoleHelper;
use App\Models\Auth\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class FixPermissionsForPaymentExportPdf extends Migration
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
                    'id' => ConstantRoleHelper::ROUTE_PAYMENT_EXPORT_PDF_BULK,
                    'group' => 'payment',
                    'name' => 'exportPaymentPdfBulk',
                    'action' => 'view',
                ],
            ]
        );

        DB::table('role_routes')->insert(
            [
                [
                    'route_id' => ConstantRoleHelper::ROUTE_PAYMENT_EXPORT_PDF_BULK,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_PAYMENT_EXPORT_PDF_BULK,
                    'role_id' => User::ROLE_MANAGER,
                ],
            ]
        );
    }
}
