<?php

use App\Models\Auth\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use App\Helpers\ConstantRoleHelper;

class CreateRoutesAndRoleRoutes extends Migration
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
                    'id' => ConstantRoleHelper::ROUTE_USER_VIEW,
                    'group' => 'user',
                    'name' => 'getUser',
                    'action' => 'view',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_USER_UPDATE,
                    'group' => 'user',
                    'name' => 'updateUser',
                    'action' => 'update',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_USER_ENABLE,
                    'group' => 'user',
                    'name' => 'enableUser',
                    'action' => 'update',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_USER_LIST,
                    'group' => 'user',
                    'name' => 'listUser',
                    'action' => 'list',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_USER_CREATE,
                    'group' => 'user',
                    'name' => 'createUser',
                    'action' => 'create',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_EMAIL_UPDATE,
                    'group' => 'email',
                    'name' => 'updateEmail',
                    'action' => 'update',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_PASSWORD_UPDATE,
                    'group' => 'password',
                    'name' => 'updatePassword',
                    'action' => 'update',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_CURRENT_VIEW,
                    'group' => 'current',
                    'name' => 'getCurrent',
                    'action' => 'view',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_CURRENT_UPDATE,
                    'group' => 'current',
                    'name' => 'updateCurrent',
                    'action' => 'update',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_WAREHOUSE_LIST,
                    'group' => 'warehouse',
                    'name' => 'listWarehouse',
                    'action' => 'list',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_WAREHOUSE_CREATE,
                    'group' => 'warehouse',
                    'name' => 'createWarehouse',
                    'action' => 'create',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_WAREHOUSE_DELETE,
                    'group' => 'warehouse',
                    'name' => 'deleteWarehouse',
                    'action' => 'delete',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_WAREHOUSE_VIEW,
                    'group' => 'warehouse',
                    'name' => 'viewWarehouse',
                    'action' => 'view',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_WAREHOUSE_UPDATE,
                    'group' => 'warehouse',
                    'name' => 'updateWarehouse',
                    'action' => 'update',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_WAREHOUSE_ENABLE,
                    'group' => 'warehouse',
                    'name' => 'enableWarehouse',
                    'action' => 'update',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_ITEM_UPC_CHECK,
                    'group' => 'item',
                    'name' => 'checkUpc',
                    'action' => 'create',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_ITEM_CREATE,
                    'group' => 'item',
                    'name' => 'createItem',
                    'action' => 'create',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_ITEM_VIEW,
                    'group' => 'item',
                    'name' => 'viewItem',
                    'action' => 'view',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_ITEM_ENABLE,
                    'group' => 'item',
                    'name' => 'enableItem',
                    'action' => 'update',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_ITEM_DELETE,
                    'group' => 'item',
                    'name' => 'deleteItem',
                    'action' => 'delete',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_ITEM_LIST,
                    'group' => 'item',
                    'name' => 'listItem',
                    'action' => 'list',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_ITEM_UPDATE,
                    'group' => 'item',
                    'name' => 'updateItem',
                    'action' => 'update',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_INVENTORY_ADJUSTMENT_LIST,
                    'group' => 'inventory',
                    'name' => 'listInventoryAdjustment',
                    'action' => 'list',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_INVENTORY_ADJUSTMENT_TOTAL,
                    'group' => 'inventory',
                    'name' => 'totalInventoryAdjustment',
                    'action' => 'list',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_INVENTORY_ADJUSTMENT_DELETE,
                    'group' => 'inventory',
                    'name' => 'deleteInventoryAdjustment',
                    'action' => 'delete',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_INVENTORY_ADJUSTMENT_UPDATE,
                    'group' => 'inventory',
                    'name' => 'updateInventoryAdjustment',
                    'action' => 'update',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_INVENTORY_ADJUSTMENT_CREATE,
                    'group' => 'inventory',
                    'name' => 'createInventoryAdjustment',
                    'action' => 'create',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_SERIAL_CREATE,
                    'group' => 'serial',
                    'name' => 'createSerial',
                    'action' => 'create',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_SERIAL_UPDATE,
                    'group' => 'serial',
                    'name' => 'updateSerial',
                    'action' => 'update',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_SERIAL_DELETE,
                    'group' => 'serial',
                    'name' => 'deleteSerial',
                    'action' => 'delete',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_SERIAL_LIST,
                    'group' => 'serial',
                    'name' => 'listSerial',
                    'action' => 'list',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_TRACKING_NUMBER_LIST,
                    'group' => 'tracking',
                    'name' => 'listTrackingNumber',
                    'action' => 'list',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_TRACKING_NUMBER_VIEW,
                    'group' => 'tracking',
                    'name' => 'viewTrackingNumber',
                    'action' => 'view',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_TRACKING_NUMBER_LIST_OWN,
                    'group' => 'tracking',
                    'name' => ConstantRoleHelper::LIST_TRACKING_NUMBER_OWN,
                    'action' => 'listOwn',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_TRACKING_NUMBER_VIEW_OWN,
                    'group' => 'tracking',
                    'name' => ConstantRoleHelper::VIEW_TRACKING_NUMBER_OWN,
                    'action' => 'viewOwn',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_TRACKING_NUMBER_TOTAL,
                    'group' => 'tracking',
                    'name' => 'totalTrackingNumber',
                    'action' => 'list',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_TRACKING_NUMBER_TOTAL_OWN,
                    'group' => 'tracking',
                    'name' => ConstantRoleHelper::TOTAL_TRACKING_NUMBER_OWN,
                    'action' => 'listOwn',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_TRACKING_NUMBER_REJECT,
                    'group' => 'tracking',
                    'name' => 'rejectTrackingNumber',
                    'action' => 'update',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_TRACKING_NUMBER_DELETE,
                    'group' => 'tracking',
                    'name' => 'deleteTrackingNumber',
                    'action' => 'delete',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_TRACKING_NUMBER_DELETE_OWN,
                    'group' => 'tracking',
                    'name' => ConstantRoleHelper::DELETE_TRACKING_NUMBER_OWN,
                    'action' => 'deleteOwn',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_TRACKING_NUMBER_CREATE,
                    'group' => 'tracking',
                    'name' => 'createTrackingNumber',
                    'action' => 'create',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_TRACKING_NUMBER_UPDATE,
                    'group' => 'tracking',
                    'name' => 'updateTrackingNumber',
                    'action' => 'update',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_TRACKING_NUMBER_PACKAGE_ITEMS,
                    'group' => 'tracking',
                    'name' => 'packageItemsTrackingNumber',
                    'action' => 'view',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_RECEIPT_CREATE,
                    'group' => 'receipt',
                    'name' => 'createReceipt',
                    'action' => 'create',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_RECEIPT_ITEM_CREATE,
                    'group' => 'receipt',
                    'name' => 'createReceiptItem',
                    'action' => 'create',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_RECEIPT_SEARCH_TRACKING,
                    'group' => 'receipt',
                    'name' => 'searchReceipt',
                    'action' => 'view',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_RECEIPT_UPDATE,
                    'group' => 'receipt',
                    'name' => 'updateReceipt',
                    'action' => 'update',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_RECEIVING_CREATE,
                    'group' => 'receiving',
                    'name' => 'createReceiving',
                    'action' => 'create',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_RECEIVING_LIST,
                    'group' => 'receiving',
                    'name' => 'listReceiving',
                    'action' => 'list',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_RECEIVING_VIEW,
                    'group' => 'receiving',
                    'name' => 'viewReceiving',
                    'action' => 'view',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_RECEIVING_LIST_OWN,
                    'group' => 'receiving',
                    'name' => ConstantRoleHelper::LIST_RECEIVING_OWN,
                    'action' => 'listOwn',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_RECEIVING_SWITCH,
                    'group' => 'receiving',
                    'name' => 'switchReceiving',
                    'action' => 'update',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_RECEIVING_DELETE,
                    'group' => 'receiving',
                    'name' => 'deleteReceiving',
                    'action' => 'delete',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_RECEIVING_UPDATE,
                    'group' => 'receiving',
                    'name' => 'updateReceiving',
                    'action' => 'update',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_RECEIVING_PACKAGE_ITEMS,
                    'group' => 'receiving',
                    'name' => 'packageReceiving',
                    'action' => 'list',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_RECEIVING_PACKAGE_ITEMS_OWN,
                    'group' => 'receiving',
                    'name' => ConstantRoleHelper::VIEW_RECEIVING_PACKAGE_OWN,
                    'action' => 'listOwn',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_PAYMENT_VIEW,
                    'group' => 'payment',
                    'name' => 'viewPayment',
                    'action' => 'view',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_PAYMENT_VIEW_OWN,
                    'group' => 'payment',
                    'name' => ConstantRoleHelper::VIEW_PAYMENT_OWN,
                    'action' => 'viewOwn',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_PAYMENT_LIST,
                    'group' => 'payment',
                    'name' => 'listPayment',
                    'action' => 'list',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_PAYMENT_LIST_OWN,
                    'group' => 'payment',
                    'name' => ConstantRoleHelper::LIST_PAYMENT_OWN,
                    'action' => 'listOwn',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_PAYMENT_LIST_TOTAL,
                    'group' => 'payment',
                    'name' => 'totalPayment',
                    'action' => 'list',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_PAYMENT_LIST_TOTAL_OWN,
                    'group' => 'payment',
                    'name' => ConstantRoleHelper::TOTAL_PAYMENT_OWN,
                    'action' => 'listOwn',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_PAYMENT_DELETE,
                    'group' => 'payment',
                    'name' => 'deletePayment',
                    'action' => 'update',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_PAYMENT_CREATE,
                    'group' => 'payment',
                    'name' => 'createPayment',
                    'action' => 'create',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_PAYMENT_UPDATE,
                    'group' => 'payment',
                    'name' => 'updatePayment',
                    'action' => 'update',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_PAYMENT_BALANCE,
                    'group' => 'payment',
                    'name' => 'balancePayment',
                    'action' => 'view',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_PAYMENT_CHANGE,
                    'group' => 'payment',
                    'name' => 'changePayment',
                    'action' => 'update',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_PAYMENT_CHANGE_ORDER,
                    'group' => 'payment',
                    'name' => 'changePaymentOrder',
                    'action' => 'update',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_PAYMENT_CHANGE_ORDER_ALL,
                    'group' => 'payment',
                    'name' => 'changePaymentOrderAll',
                    'action' => 'update',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_PAYMENT_CHANGE_BULK,
                    'group' => 'payment',
                    'name' => 'changePaymentBulk',
                    'action' => 'update',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_INVOICE_LIST,
                    'group' => 'invoice',
                    'name' => 'listInvoice',
                    'action' => 'list',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_INVOICE_VIEW,
                    'group' => 'invoice',
                    'name' => 'viewInvoice',
                    'action' => 'view',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_INVOICE_DELETE,
                    'group' => 'invoice',
                    'name' => 'deleteInvoice',
                    'action' => 'delete',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_INVOICE_TRACKING_DELETE,
                    'group' => 'invoiceTracking',
                    'name' => 'deleteInvoiceTracking',
                    'action' => 'delete',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_BACKUP_CREATE,
                    'group' => 'backup',
                    'name' => 'createBackup',
                    'action' => 'create',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_BACKUP_VIEW,
                    'group' => 'backup',
                    'name' => 'viewBackup',
                    'action' => 'view',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_BACKUP_DELETE,
                    'group' => 'backup',
                    'name' => 'deleteBackup',
                    'action' => 'delete',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_CREDIT_CHARGE_VIEW,
                    'group' => 'creditCharge',
                    'name' => 'viewCreditCharge',
                    'action' => 'view',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_CREDIT_CHARGE_UPDATE,
                    'group' => 'creditCharge',
                    'name' => 'updateCreditCharge',
                    'action' => 'update',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_CREDIT_CHARGE_DELETE,
                    'group' => 'creditCharge',
                    'name' => 'deleteCreditCharge',
                    'action' => 'delete',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_CREDIT_CHARGE_CREATE,
                    'group' => 'creditCharge',
                    'name' => 'createCreditCharge',
                    'action' => 'create',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_CREDIT_CHARGE_TOTAL,
                    'group' => 'creditCharge',
                    'name' => 'totalCreditCharge',
                    'action' => 'view',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_CREDIT_CHARGE_LIST,
                    'group' => 'creditCharge',
                    'name' => 'listCreditCharge',
                    'action' => 'list',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_CREDIT_CHARGE_LIST_OWN,
                    'group' => 'tracking',
                    'name' => ConstantRoleHelper::LIST_CREDIT_CHARGE_OWN,
                    'action' => 'listOwn',
                ],
            ]
        );

        DB::table('role_routes')->insert(
            [
                [
                    'route_id' => ConstantRoleHelper::ROUTE_USER_VIEW,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_USER_UPDATE,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_USER_LIST,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_USER_CREATE,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_USER_ENABLE,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_EMAIL_UPDATE,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_PASSWORD_UPDATE,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_CURRENT_VIEW,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_CURRENT_UPDATE,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_WAREHOUSE_LIST,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_WAREHOUSE_CREATE,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_WAREHOUSE_DELETE,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_WAREHOUSE_VIEW,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_WAREHOUSE_UPDATE,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_WAREHOUSE_ENABLE,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_ITEM_UPC_CHECK,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_ITEM_CREATE,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_ITEM_VIEW,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_ITEM_ENABLE,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_ITEM_DELETE,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_ITEM_LIST,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_ITEM_UPDATE,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_INVENTORY_ADJUSTMENT_LIST,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_INVENTORY_ADJUSTMENT_TOTAL,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_INVENTORY_ADJUSTMENT_DELETE,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_INVENTORY_ADJUSTMENT_UPDATE,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_INVENTORY_ADJUSTMENT_CREATE,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_SERIAL_LIST,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_SERIAL_DELETE,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_SERIAL_UPDATE,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_SERIAL_CREATE,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_TRACKING_NUMBER_LIST,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_TRACKING_NUMBER_VIEW,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_TRACKING_NUMBER_TOTAL,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_TRACKING_NUMBER_REJECT,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_TRACKING_NUMBER_DELETE,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_TRACKING_NUMBER_UPDATE,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_TRACKING_NUMBER_CREATE,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_TRACKING_NUMBER_PACKAGE_ITEMS,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_RECEIPT_CREATE,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_RECEIPT_ITEM_CREATE,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_RECEIPT_SEARCH_TRACKING,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_RECEIPT_UPDATE,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_RECEIVING_CREATE,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_RECEIVING_LIST,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_RECEIVING_VIEW,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'role_id' => User::ROLE_ADMIN,
                    'route_id' => ConstantRoleHelper::ROUTE_RECEIVING_SWITCH,
                ],
                [
                    'role_id' => User::ROLE_ADMIN,
                    'route_id' => ConstantRoleHelper::ROUTE_RECEIVING_DELETE,
                ],
                [
                    'role_id' => User::ROLE_ADMIN,
                    'route_id' => ConstantRoleHelper::ROUTE_RECEIVING_UPDATE,
                ],
                [
                    'role_id' => User::ROLE_ADMIN,
                    'route_id' => ConstantRoleHelper::ROUTE_RECEIVING_PACKAGE_ITEMS,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_PAYMENT_VIEW,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_PAYMENT_LIST,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_PAYMENT_LIST_TOTAL,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_PAYMENT_DELETE,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_PAYMENT_CREATE,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_PAYMENT_UPDATE,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_PAYMENT_CHANGE,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_PAYMENT_CHANGE_ORDER,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_PAYMENT_CHANGE_ORDER_ALL,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_PAYMENT_CHANGE_BULK,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_INVOICE_LIST,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_INVOICE_VIEW,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_INVOICE_DELETE,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_INVOICE_TRACKING_DELETE,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_BACKUP_CREATE,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_BACKUP_VIEW,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_BACKUP_DELETE,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_CREDIT_CHARGE_DELETE,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_CREDIT_CHARGE_CREATE,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_CREDIT_CHARGE_UPDATE,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_CREDIT_CHARGE_VIEW,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_CREDIT_CHARGE_TOTAL,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_CREDIT_CHARGE_LIST,
                    'role_id' => User::ROLE_ADMIN,
                ],



















                [
                    'route_id' => ConstantRoleHelper::ROUTE_USER_VIEW,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_USER_UPDATE,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_USER_LIST,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_USER_CREATE,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_USER_ENABLE,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_EMAIL_UPDATE,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_PASSWORD_UPDATE,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_CURRENT_VIEW,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_CURRENT_UPDATE,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_WAREHOUSE_LIST,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_WAREHOUSE_CREATE,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_WAREHOUSE_DELETE,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_WAREHOUSE_VIEW,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_WAREHOUSE_UPDATE,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_WAREHOUSE_ENABLE,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_ITEM_UPC_CHECK,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_ITEM_CREATE,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_ITEM_VIEW,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_ITEM_ENABLE,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_ITEM_DELETE,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_ITEM_LIST,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_ITEM_UPDATE,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_INVENTORY_ADJUSTMENT_LIST,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_INVENTORY_ADJUSTMENT_TOTAL,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_INVENTORY_ADJUSTMENT_DELETE,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_INVENTORY_ADJUSTMENT_UPDATE,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_INVENTORY_ADJUSTMENT_CREATE,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_SERIAL_LIST,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_SERIAL_DELETE,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_SERIAL_UPDATE,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_SERIAL_CREATE,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_TRACKING_NUMBER_LIST,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_TRACKING_NUMBER_VIEW,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_TRACKING_NUMBER_TOTAL,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_TRACKING_NUMBER_REJECT,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_TRACKING_NUMBER_DELETE,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_TRACKING_NUMBER_UPDATE,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_TRACKING_NUMBER_CREATE,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_TRACKING_NUMBER_PACKAGE_ITEMS,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_RECEIPT_CREATE,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_RECEIPT_ITEM_CREATE,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_RECEIPT_SEARCH_TRACKING,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_RECEIPT_UPDATE,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_RECEIVING_CREATE,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_RECEIVING_LIST,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_RECEIVING_VIEW,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_RECEIVING_SWITCH,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_RECEIVING_DELETE,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_RECEIVING_UPDATE,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_RECEIVING_PACKAGE_ITEMS,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_PAYMENT_VIEW,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_PAYMENT_LIST,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_PAYMENT_LIST_TOTAL,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_PAYMENT_DELETE,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_PAYMENT_CREATE,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_PAYMENT_UPDATE,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_PAYMENT_CHANGE,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_PAYMENT_CHANGE_ORDER,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_PAYMENT_CHANGE_ORDER_ALL,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_PAYMENT_CHANGE_BULK,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_INVOICE_LIST,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_INVOICE_VIEW,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_INVOICE_DELETE,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_INVOICE_TRACKING_DELETE,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_BACKUP_CREATE,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_BACKUP_VIEW,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_BACKUP_DELETE,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_CREDIT_CHARGE_DELETE,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_CREDIT_CHARGE_CREATE,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_CREDIT_CHARGE_UPDATE,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_CREDIT_CHARGE_VIEW,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_CREDIT_CHARGE_TOTAL,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_CREDIT_CHARGE_LIST,
                    'role_id' => User::ROLE_MANAGER,
                ],



























                [
                    'route_id' => ConstantRoleHelper::ROUTE_EMAIL_UPDATE,
                    'role_id' => User::ROLE_BUYER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_PASSWORD_UPDATE,
                    'role_id' => User::ROLE_BUYER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_CURRENT_VIEW,
                    'role_id' => User::ROLE_BUYER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_CURRENT_UPDATE,
                    'role_id' => User::ROLE_BUYER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_USER_ENABLE,
                    'role_id' => User::ROLE_BUYER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_TRACKING_NUMBER_LIST,
                    'role_id' => User::ROLE_BUYER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_TRACKING_NUMBER_VIEW,
                    'role_id' => User::ROLE_BUYER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_TRACKING_NUMBER_LIST_OWN,
                    'role_id' => User::ROLE_BUYER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_TRACKING_NUMBER_TOTAL,
                    'role_id' => User::ROLE_BUYER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_TRACKING_NUMBER_TOTAL_OWN,
                    'role_id' => User::ROLE_BUYER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_TRACKING_NUMBER_VIEW_OWN,
                    'role_id' => User::ROLE_BUYER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_TRACKING_NUMBER_DELETE,
                    'role_id' => User::ROLE_BUYER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_TRACKING_NUMBER_DELETE_OWN,
                    'role_id' => User::ROLE_BUYER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_TRACKING_NUMBER_CREATE,
                    'role_id' => User::ROLE_BUYER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_TRACKING_NUMBER_UPDATE,
                    'role_id' => User::ROLE_BUYER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_TRACKING_NUMBER_PACKAGE_ITEMS,
                    'role_id' => User::ROLE_BUYER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_RECEIVING_LIST,
                    'role_id' => User::ROLE_BUYER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_RECEIVING_LIST_OWN,
                    'role_id' => User::ROLE_BUYER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_RECEIVING_PACKAGE_ITEMS,
                    'role_id' => User::ROLE_BUYER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_RECEIVING_PACKAGE_ITEMS_OWN,
                    'role_id' => User::ROLE_BUYER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_PAYMENT_VIEW_OWN,
                    'role_id' => User::ROLE_BUYER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_PAYMENT_LIST_OWN,
                    'role_id' => User::ROLE_BUYER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_PAYMENT_LIST_TOTAL_OWN,
                    'role_id' => User::ROLE_BUYER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_PAYMENT_CREATE,
                    'role_id' => User::ROLE_BUYER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_PAYMENT_UPDATE,
                    'role_id' => User::ROLE_BUYER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_PAYMENT_CHANGE,
                    'role_id' => User::ROLE_BUYER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_PAYMENT_CHANGE_ORDER,
                    'role_id' => User::ROLE_BUYER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_PAYMENT_CHANGE_ORDER_ALL,
                    'role_id' => User::ROLE_BUYER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_PAYMENT_CHANGE_BULK,
                    'role_id' => User::ROLE_BUYER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_PAYMENT_BALANCE,
                    'role_id' => User::ROLE_BUYER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_CREDIT_CHARGE_DELETE,
                    'role_id' => User::ROLE_BUYER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_CREDIT_CHARGE_CREATE,
                    'role_id' => User::ROLE_BUYER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_CREDIT_CHARGE_UPDATE,
                    'role_id' => User::ROLE_BUYER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_CREDIT_CHARGE_VIEW,
                    'role_id' => User::ROLE_BUYER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_CREDIT_CHARGE_TOTAL,
                    'role_id' => User::ROLE_BUYER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_CREDIT_CHARGE_LIST,
                    'role_id' => User::ROLE_BUYER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_CREDIT_CHARGE_LIST_OWN,
                    'role_id' => User::ROLE_BUYER,
                ],













                [
                    'route_id' => ConstantRoleHelper::ROUTE_EMAIL_UPDATE,
                    'role_id' => User::ROLE_RECEIVER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_PASSWORD_UPDATE,
                    'role_id' => User::ROLE_RECEIVER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_CURRENT_VIEW,
                    'role_id' => User::ROLE_RECEIVER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_CURRENT_UPDATE,
                    'role_id' => User::ROLE_RECEIVER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_USER_ENABLE,
                    'role_id' => User::ROLE_RECEIVER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_USER_LIST,
                    'role_id' => User::ROLE_RECEIVER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_WAREHOUSE_LIST,
                    'role_id' => User::ROLE_RECEIVER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_TRACKING_NUMBER_CREATE,
                    'role_id' => User::ROLE_RECEIVER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_SERIAL_CREATE,
                    'role_id' => User::ROLE_RECEIVER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_RECEIPT_CREATE,
                    'role_id' => User::ROLE_RECEIVER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_RECEIPT_ITEM_CREATE,
                    'role_id' => User::ROLE_RECEIVER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_RECEIPT_SEARCH_TRACKING,
                    'role_id' => User::ROLE_RECEIVER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_RECEIPT_UPDATE,
                    'role_id' => User::ROLE_RECEIVER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_ITEM_LIST,
                    'role_id' => User::ROLE_RECEIVER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_ITEM_VIEW,
                    'role_id' => User::ROLE_RECEIVER,
                ],
            ]
        );
    }
}
