<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use App\Helpers\ConstantRoleHelper;

class AddValueToSettingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::table('settings')->insert(
            [
                [
                    'id' => ConstantRoleHelper::ROUTE_TICKET_CREATE,
                    'key' => 'uidMinValue',
                    'value' => '10000',
                    'created_at' => time(),
                    'updated_at' => time(),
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
        
    }
}
