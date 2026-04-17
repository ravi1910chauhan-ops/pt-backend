<?php

use App\Helpers\ConstantRoleHelper;
use App\Models\Auth\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use App\Helpers\PermissionHelper;

class AddPermissions8ForSavedReply extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        PermissionHelper::removeRoutes([
            ConstantRoleHelper::ROUTE_SAVED_REPLY_CREATE,
            ConstantRoleHelper::ROUTE_SAVED_REPLY_UPDATE,
            ConstantRoleHelper::ROUTE_SAVED_REPLY_DELETE,
            ConstantRoleHelper::ROUTE_SAVED_REPLY_LIST,
        ]);
        DB::table('routes')->insert(
            [
                [
                    'id' => ConstantRoleHelper::ROUTE_SAVED_REPLY_CREATE,
                    'group' => 'savedReply',
                    'name' => 'savedReplyCreate',
                    'action' => 'create',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_SAVED_REPLY_UPDATE,
                    'group' => 'savedReply',
                    'name' => 'savedReplyUpdate',
                    'action' => 'update',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_SAVED_REPLY_DELETE,
                    'group' => 'savedReply',
                    'name' => 'savedReplyDelete',
                    'action' => 'delete',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_SAVED_REPLY_LIST,
                    'group' => 'savedReply',
                    'name' => 'savedReplyList',
                    'action' => 'list',
                ],
            ]
        );

        DB::table('role_routes')->insert(
            [
                [
                    'route_id' => ConstantRoleHelper::ROUTE_SAVED_REPLY_CREATE,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_SAVED_REPLY_CREATE,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_SAVED_REPLY_UPDATE,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_SAVED_REPLY_UPDATE,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_SAVED_REPLY_DELETE,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_SAVED_REPLY_DELETE,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_SAVED_REPLY_LIST,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_SAVED_REPLY_LIST,
                    'role_id' => User::ROLE_MANAGER,
                ],
            ]
        );
    }
}
