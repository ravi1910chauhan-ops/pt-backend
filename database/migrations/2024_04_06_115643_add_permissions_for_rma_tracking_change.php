<?php

use App\Models\Auth\User;
use Illuminate\Database\Migrations\Migration;

class AddPermissionsForRmaTrackingChange extends Migration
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
                'group' => 'rma',
                'name' => 'changeRma',
                'action' => 'update',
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
