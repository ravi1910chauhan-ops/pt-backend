<?php

use App\Helpers\ConstantRoleHelper;
use App\Models\Auth\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use App\Helpers\PermissionHelper;

class AddPermissionsForFile extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        PermissionHelper::removeRoutes([
            ConstantRoleHelper::ROUTE_FILE_CREATE,
            ConstantRoleHelper::ROUTE_FILE_VIEW,
            ConstantRoleHelper::ROUTE_FILE_VIEW_OWN,
            ConstantRoleHelper::ROUTE_FILE_DELETE,
            ConstantRoleHelper::ROUTE_FILE_DELETE_OWN,
        ]);
        DB::table('routes')->insert(
            [
                [
                    'id' => ConstantRoleHelper::ROUTE_FILE_CREATE,
                    'group' => 'file',
                    'name' => 'uploadFile',
                    'action' => 'create',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_FILE_VIEW,
                    'group' => 'file',
                    'name' => 'viewFile',
                    'action' => 'view',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_FILE_VIEW_OWN,
                    'group' => 'file',
                    'name' => 'viewFileOwn',
                    'action' => 'viewOwn',
                ],                
                [
                    'id' => ConstantRoleHelper::ROUTE_FILE_DELETE,
                    'group' => 'file',
                    'name' => 'deleteFile',
                    'action' => 'delete',
                ],
[
                    'id' => ConstantRoleHelper::ROUTE_FILE_DELETE_OWN,
                    'group' => 'file',
                    'name' => 'deleteFileOwn',
                    'action' => 'deleteOwn',
                ],
            ]
        );

        DB::table('role_routes')->insert(
            [
                [
                    'route_id' => ConstantRoleHelper::ROUTE_FILE_CREATE,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_FILE_VIEW,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_FILE_VIEW_OWN,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_FILE_DELETE,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_FILE_DELETE_OWN,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_FILE_CREATE,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_FILE_VIEW,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_FILE_VIEW_OWN,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_FILE_DELETE,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_FILE_DELETE_OWN,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_FILE_CREATE,
                    'role_id' => User::ROLE_BUYER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_FILE_VIEW,
                    'role_id' => User::ROLE_BUYER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_FILE_VIEW_OWN,
                    'role_id' => User::ROLE_BUYER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_FILE_DELETE,
                    'role_id' => User::ROLE_BUYER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_FILE_DELETE_OWN,
                    'role_id' => User::ROLE_BUYER,
                ],
            ]
        );
    }
}
