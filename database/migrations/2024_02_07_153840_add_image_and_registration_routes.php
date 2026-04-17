<?php

use App\Helpers\ConstantRoleHelper;
use App\Models\Auth\User;
use Illuminate\Database\Migrations\Migration;

class AddImageAndRegistrationRoutes extends Migration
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
                    'id' => ConstantRoleHelper::ROUTE_IMAGE_CREATE,
                    'group' => 'image',
                    'name' => 'createImage',
                    'action' => 'create',
                ],
            ]
        );
        DB::table('role_routes')->insert(
            [
                [
                    'route_id' => ConstantRoleHelper::ROUTE_IMAGE_CREATE,
                    'role_id' => User::ROLE_ADMIN
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_IMAGE_CREATE,
                    'role_id' => User::ROLE_MANAGER
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_IMAGE_CREATE,
                    'role_id' => User::ROLE_RECEIVER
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
