<?php

use App\Helpers\ConstantRoleHelper;
use App\Models\Auth\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class FixPermissionsForTicketBuyer extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    { 
        $routes = [
            [
                'route_id' => ConstantRoleHelper::ROUTE_FILE_DELETE,
                'role_id' => User::ROLE_BUYER,
            ],
            [
                'route_id' => ConstantRoleHelper::ROUTE_FILE_DELETE_OWN,
                'role_id' => User::ROLE_BUYER,
            ],
            [
                'route_id' => ConstantRoleHelper::ROUTE_TICKET_DELETE,
                'role_id' => User::ROLE_BUYER,
            ],
        ];
        foreach ($routes as $route) {
            DB::table('role_routes')->where('route_id', $route['route_id'])
                ->where('role_id', $route['role_id'])->delete();
        }
    }
}
