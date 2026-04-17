<?php

use App\Helpers\ConstantRoleHelper;
use App\Models\Auth\User;
use Illuminate\Database\Migrations\Migration;

class AddAccessToFileUploadForReceiver extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::table('role_routes')->insert(
            [
                [
                    'route_id' => ConstantRoleHelper::ROUTE_FILE_CREATE,
                    'role_id' => User::ROLE_RECEIVER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_FILE_VIEW,
                    'role_id' => User::ROLE_RECEIVER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_FILE_VIEW_OWN,
                    'role_id' => User::ROLE_RECEIVER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_FILE_DELETE,
                    'role_id' => User::ROLE_RECEIVER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_FILE_DELETE_OWN,
                    'role_id' => User::ROLE_RECEIVER,
                ]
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
    }
}
