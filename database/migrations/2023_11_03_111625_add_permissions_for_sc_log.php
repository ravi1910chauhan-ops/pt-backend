<?php

use App\Helpers\ConstantRoleHelper;
use App\Models\Auth\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddPermissionsForScLog extends Migration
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
                    'id' => ConstantRoleHelper::ROUTE_SELLERCLOUD_LOG,
                    'group' => 'sellercloud',
                    'name' => 'listSellercloud',
                    'action' => 'list',
                ],
            ]
        );

        DB::table('role_routes')->insert(
            [
                [
                    'route_id' => ConstantRoleHelper::ROUTE_SELLERCLOUD_LOG,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_SELLERCLOUD_LOG,
                    'role_id' => User::ROLE_MANAGER,
                ],
            ]
        );
    }
}
