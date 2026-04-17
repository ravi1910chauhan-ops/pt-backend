<?php

use App\Models\Auth\User;
use Illuminate\Database\Migrations\Migration;

class AddSellercloudLogExportPermissions extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $routeUd = DB::table('routes')->insertGetId(
            [
                'group' => 'sellercloud',
                'name' => 'exportSellercloudLog',
                'action' => 'list',
            ]
        );

        DB::table('role_routes')->insert(
            [
                [
                    'route_id' => $routeUd,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => $routeUd,
                    'role_id' => User::ROLE_MANAGER,
                ],
            ]
        );
    }
}
