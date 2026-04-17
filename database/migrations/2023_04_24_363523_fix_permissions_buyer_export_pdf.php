<?php

use App\Helpers\ConstantRoleHelper;
use App\Models\Auth\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class FixPermissionsBuyerExportPdf extends Migration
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
                    'route_id' => ConstantRoleHelper::ROUTE_RECEIVING_PDF,
                    'role_id' => User::ROLE_BUYER,
                ],
            ]
        );
    }
}
