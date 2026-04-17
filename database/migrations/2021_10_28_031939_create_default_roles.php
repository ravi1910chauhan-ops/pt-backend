<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateDefaultRoles extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::table('roles')->insert([
            [
                'name'     => 'admin',
                'editable' => false,
            ],
            [
                'name'     => 'manager',
                'editable' => true,
            ],
            [
                'name'     => 'bayer',
                'editable' => false,
            ],
            [
                'name'     => 'receiver',
                'editable' => false,
            ]
        ]);
    }
}
