<?php

use App\Helpers\ConstantRoleHelper;
use App\Models\Auth\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddPermissionsForInventoryAdjustmentExport extends Migration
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
                    'id' => ConstantRoleHelper::ROUTE_INVENTORY_ADJUSTMENT_EXPORT,
                    'group' => 'inventory',
                    'name' => 'exportInventoryAdjustment',
                    'action' => 'list',
                ],
            ]
        );

        DB::table('role_routes')->insert(
            [
                [
                    'route_id' => ConstantRoleHelper::ROUTE_INVENTORY_ADJUSTMENT_EXPORT,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_INVENTORY_ADJUSTMENT_EXPORT,
                    'role_id' => User::ROLE_MANAGER,
                ],
            ]
        );
    }
}
