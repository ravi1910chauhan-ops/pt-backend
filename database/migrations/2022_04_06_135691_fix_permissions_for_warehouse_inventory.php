<?php

use App\Helpers\ConstantRoleHelper;
use App\Models\Auth\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class FixPermissionsForWarehouseInventory extends Migration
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
                    'id' => ConstantRoleHelper::ROUTE_WAREHOUSE_INVENTORY,
                    'group' => 'warehouse',
                    'name' => 'inventoryWarehouse',
                    'action' => 'view',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_WAREHOUSE_INVENTORY_EXPORT,
                    'group' => 'warehouse',
                    'name' => 'inventoryWarehouseExport',
                    'action' => 'view',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_GENERAL_SEARCH,
                    'group' => 'search',
                    'name' => 'generalSearch',
                    'action' => 'list',
                ],
            ]
        );

        DB::table('role_routes')->insert(
            [
                [
                    'route_id' => ConstantRoleHelper::ROUTE_WAREHOUSE_INVENTORY,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_WAREHOUSE_INVENTORY_EXPORT,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_GENERAL_SEARCH,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_WAREHOUSE_INVENTORY,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_WAREHOUSE_INVENTORY_EXPORT,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_GENERAL_SEARCH,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_GENERAL_SEARCH,
                    'role_id' => User::ROLE_BUYER,
                ],
            ]
        );
    }
}
