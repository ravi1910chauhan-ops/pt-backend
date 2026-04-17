<?php

use App\Helpers\ConstantRoleHelper;
use App\Models\Auth\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class FixPermissionsForInvoice extends Migration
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
                    'id' => ConstantRoleHelper::ROUTE_INVOICE_CREATE,
                    'group' => 'invoice',
                    'name' => 'createInvoice',
                    'action' => 'create',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_INVOICE_UPDATE,
                    'group' => 'invoice',
                    'name' => 'updateInvoice',
                    'action' => 'update',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_ITEM_EXPORT,
                    'group' => 'item',
                    'name' => 'exportItem',
                    'action' => 'list',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_RECEIVING_EXPORT,
                    'group' => 'receiving',
                    'name' => 'listReceivingExport',
                    'action' => 'list',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_PAYMENT_EXPORT,
                    'group' => 'payment',
                    'name' => 'listPaymentExport',
                    'action' => 'list',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_INVOICE_EXPORT,
                    'group' => 'invoice',
                    'name' => 'listInvoiceExport',
                    'action' => 'list',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_ITEM_INVENTORY,
                    'group' => 'item',
                    'name' => 'inventoryItem',
                    'action' => 'view',
                ],
            ]
        );

        DB::table('role_routes')->insert(
            [
                [
                    'route_id' => ConstantRoleHelper::ROUTE_INVOICE_CREATE,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_INVOICE_UPDATE,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_ITEM_EXPORT,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_RECEIVING_EXPORT,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_PAYMENT_EXPORT,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_INVOICE_EXPORT,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_ITEM_INVENTORY,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_INVOICE_CREATE,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_INVOICE_UPDATE,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_ITEM_EXPORT,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_RECEIVING_EXPORT,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_PAYMENT_EXPORT,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_INVOICE_EXPORT,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_ITEM_INVENTORY,
                    'role_id' => User::ROLE_MANAGER,
                ],
            ]
        );
    }
}
