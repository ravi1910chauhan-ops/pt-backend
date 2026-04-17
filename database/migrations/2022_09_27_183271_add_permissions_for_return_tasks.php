<?php

use App\Helpers\ConstantRoleHelper;
use App\Models\Auth\User;
use App\Models\Role\RoleRoute;
use App\Models\Role\Route;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddPermissionsForReturnTasks extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        RoleRoute::query()->where('route_id', ConstantRoleHelper::ROUTE_SAVED_REPLY_BULK)->delete();
        Route::query()->where('id', ConstantRoleHelper::ROUTE_SAVED_REPLY_BULK)->delete();
        DB::table('routes')->insert(
            [
                [
                    'id' => ConstantRoleHelper::ROUTE_RETURN_TASK_CREATE,
                    'group' => 'returnTask',
                    'name' => 'returnTaskCreate',
                    'action' => 'create',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_RETURN_TASK_LIST,
                    'group' => 'returnTask',
                    'name' => 'returnTaskList',
                    'action' => 'list',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_RETURN_TASK_VIEW,
                    'group' => 'returnTask',
                    'name' => 'returnTaskView',
                    'action' => 'view',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_RETURN_TASK_DELETE,
                    'group' => 'returnTask',
                    'name' => 'returnTaskDelete',
                    'action' => 'delete',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_RETURN_TASK_EXPORT,
                    'group' => 'returnTask',
                    'name' => 'returnTaskListExport',
                    'action' => 'list',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_RETURN_TASK_UPDATE,
                    'group' => 'returnTask',
                    'name' => 'returnTaskUpdate',
                    'action' => 'update',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_RETURN_TASK_BULK,
                    'group' => 'returnTask',
                    'name' => 'returnTaskStatusBulk',
                    'action' => 'update',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_RMA_CREATE,
                    'group' => 'rma',
                    'name' => 'rmaCreate',
                    'action' => 'create',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_RMA_DELETE,
                    'group' => 'rma',
                    'name' => 'rmaDelete',
                    'action' => 'delete',
                ],
            ]
        );

        DB::table('role_routes')->insert(
            [
                [
                    'route_id' => ConstantRoleHelper::ROUTE_RETURN_TASK_CREATE,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_RETURN_TASK_LIST,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_RETURN_TASK_VIEW,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_RETURN_TASK_DELETE,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_RETURN_TASK_EXPORT,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_RETURN_TASK_UPDATE,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_RETURN_TASK_BULK,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_RMA_CREATE,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_RMA_DELETE,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_RETURN_TASK_CREATE,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_RETURN_TASK_LIST,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_RETURN_TASK_VIEW,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_RETURN_TASK_DELETE,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_RETURN_TASK_EXPORT,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_RETURN_TASK_UPDATE,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_RETURN_TASK_BULK,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_RMA_CREATE,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_RMA_DELETE,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_RETURN_TASK_CREATE,
                    'role_id' => User::ROLE_RECEIVER,
                ],
            ]
        );
    }
}
