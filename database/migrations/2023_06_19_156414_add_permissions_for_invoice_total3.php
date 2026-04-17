<?php

use App\Helpers\ConstantRoleHelper;
use App\Models\Auth\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddPermissionsForInvoiceTotal3 extends Migration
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
                    'id' => ConstantRoleHelper::ROUTE_RECEIVING_LIST_TOTAL_OWN,
                    'group' => 'receiving',
                    'name' => ConstantRoleHelper::TOTAL_RECEIVING_OWN,
                    'action' => 'listOwn',
                ],
            ]
        );

        DB::table('role_routes')->insert(
            [
                [
                    'route_id' => ConstantRoleHelper::ROUTE_RECEIVING_LIST_TOTAL_OWN,
                    'role_id' => User::ROLE_BUYER,
                ],
            ]
        );
    }
}
