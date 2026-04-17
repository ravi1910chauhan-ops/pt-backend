<?php

use App\Helpers\ConstantRoleHelper;
use App\Models\Auth\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class FixPermissionsForTnExport2 extends Migration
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
                    'id' => ConstantRoleHelper::ROUTE_TRACKING_NUMBER_EXPORT_OWN,
                    'group' => 'tracking',
                    'name' => 'exportTrackingNumberOwn',
                    'action' => 'listOwn',
                ],
            ]
        );

        DB::table('role_routes')->insert(
            [
                [
                    'route_id' => ConstantRoleHelper::ROUTE_TRACKING_NUMBER_EXPORT_OWN,
                    'role_id' => User::ROLE_BUYER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_TRACKING_NUMBER_EXPORT,
                    'role_id' => User::ROLE_BUYER,
                ],
            ]
        );
    }
}
