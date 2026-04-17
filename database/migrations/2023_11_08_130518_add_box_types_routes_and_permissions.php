<?php

use App\Models\Auth\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddBoxTypesRoutesAndPermissions extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $listBoxTypeRouteId = DB::table('routes')->insertGetId(
            [
                'group' => 'boxType',
                'name' => 'listBoxType',
                'action' => 'list',
            ]
        );
        $viewBoxTypeRouteId = DB::table('routes')->insertGetId(
            [
                'group' => 'boxType',
                'name' => 'viewBoxType',
                'action' => 'view',
            ]
        );
        $createBoxTypeRouteId = DB::table('routes')->insertGetId(
            [
                'group' => 'boxType',
                'name' => 'createBoxType',
                'action' => 'create',
            ]
        );

        $updateBoxTypeRouteId = DB::table('routes')->insertGetId(
            [
                'group' => 'boxType',
                'name' => 'updateBoxType',
                'action' => 'update',
            ]
        );

        $deleteBoxTypeRouteId = DB::table('routes')->insertGetId(
            [
                'group' => 'boxType',
                'name' => 'deleteBoxType',
                'action' => 'delete',
            ]
        );

        DB::table('role_routes')->insert(
            [
                [
                    'route_id' => $listBoxTypeRouteId,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => $listBoxTypeRouteId,
                    'role_id' => User::ROLE_MANAGER,
                ],

                [
                    'route_id' => $viewBoxTypeRouteId,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => $viewBoxTypeRouteId,
                    'role_id' => User::ROLE_MANAGER,
                ],

                [
                    'route_id' => $createBoxTypeRouteId,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => $createBoxTypeRouteId,
                    'role_id' => User::ROLE_MANAGER,
                ],

                [
                    'route_id' => $updateBoxTypeRouteId,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => $updateBoxTypeRouteId,
                    'role_id' => User::ROLE_MANAGER,
                ],

                [
                    'route_id' => $deleteBoxTypeRouteId,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => $deleteBoxTypeRouteId,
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
