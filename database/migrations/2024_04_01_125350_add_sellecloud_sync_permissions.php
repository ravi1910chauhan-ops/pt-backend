<?php

use App\Models\Auth\User;
use Illuminate\Database\Migrations\Migration;

class AddSellecloudSyncPermissions extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $routeId = DB::table('routes')->insertGetId(
            [
                'group' => 'sellercloud',
                'name' => 'syncSellercloud',
                'action' => 'create',
            ]
        );

        DB::table('role_routes')->insert(
            [
                [
                    'route_id' => $routeId,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => $routeId,
                    'role_id' => User::ROLE_MANAGER,
                ],
            ]
        );
    }
}
