<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use App\Helpers\ConstantRoleHelper;
use App\Models\Auth\User;

class AddPermissionsForInvoices6 extends Migration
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
                    'id' => ConstantRoleHelper::ROUTE_INVOICE_PACKAGE_ITEMS,
                    'group' => 'invoice',
                    'name' => 'packageItemsInvoice',
                    'action' => 'view',
                ],
            ]
        );

        DB::table('role_routes')->insert(
            [
                [
                    'route_id' => ConstantRoleHelper::ROUTE_INVOICE_PACKAGE_ITEMS,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_INVOICE_PACKAGE_ITEMS,
                    'role_id' => User::ROLE_MANAGER,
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

    }
}
