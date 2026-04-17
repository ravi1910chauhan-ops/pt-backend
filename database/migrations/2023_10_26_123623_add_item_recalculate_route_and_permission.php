<?php

use App\Helpers\ConstantRoleHelper;
use App\Models\Auth\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddItemRecalculateRouteAndPermission extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // TODO Remove implicit routes id constant in future and do not use it at all...
        DB::table('routes')->insert(
            [
                [
                    'id' => ConstantRoleHelper::ROUTE_ITEM_RECALCULATE,
                    'group' => 'item',
                    'name' => 'recalculateItem',
                    'action' => 'update',
                ],
            ]
        );

        DB::table('role_routes')->insert(
            [
                [
                    'route_id' => ConstantRoleHelper::ROUTE_ITEM_RECALCULATE,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_ITEM_RECALCULATE,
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
        //
    }
}
