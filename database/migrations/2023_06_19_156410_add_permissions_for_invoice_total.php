<?php

use App\Helpers\ConstantRoleHelper;
use App\Models\Auth\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddPermissionsForInvoiceTotal extends Migration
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
                    'id' => ConstantRoleHelper::ROUTE_INVOICE_LIST_TOTAL,
                    'group' => 'invoice',
                    'name' => 'totalInvoice',
                    'action' => 'list',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_RECEIVING_LIST_TOTAL,
                    'group' => 'receiving',
                    'name' => 'totalReceiving',
                    'action' => 'list',
                ],
            ]
        );

        DB::table('role_routes')->insert(
            [
                [
                    'route_id' => ConstantRoleHelper::ROUTE_INVOICE_LIST_TOTAL,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_INVOICE_LIST_TOTAL,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_RECEIVING_LIST_TOTAL,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_RECEIVING_LIST_TOTAL,
                    'role_id' => User::ROLE_MANAGER,
                ],
            ]
        );
    }
}
