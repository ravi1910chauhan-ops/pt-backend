<?php

use App\Helpers\ConstantRoleHelper;
use App\Models\Auth\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class FixPermissionsForBackup extends Migration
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
                    'id' => ConstantRoleHelper::ROUTE_BACKUP_LIST,
                    'group' => 'backup',
                    'name' => 'listBackup',
                    'action' => 'list',
                ],
                [
                    'id' => ConstantRoleHelper::ROUTE_BACKUP_RESTORE,
                    'group' => 'backup',
                    'name' => 'restoreBackup',
                    'action' => 'update',
                ],
            ]
        );

        DB::table('role_routes')->insert(
            [
                [
                    'route_id' => ConstantRoleHelper::ROUTE_BACKUP_LIST,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_BACKUP_LIST,
                    'role_id' => User::ROLE_MANAGER,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_BACKUP_RESTORE,
                    'role_id' => User::ROLE_ADMIN,
                ],
                [
                    'route_id' => ConstantRoleHelper::ROUTE_BACKUP_RESTORE,
                    'role_id' => User::ROLE_MANAGER,
                ],
            ]
        );
    }
}
