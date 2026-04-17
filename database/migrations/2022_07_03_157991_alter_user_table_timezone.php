<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

class AlterUserTableTimezone extends Migration
{
    /**
     * Run the migrations.
     *
     */
    public function up()
    {        
        Schema::table('users', function($table) {
            $table->integer('time_offset')->nullable();
        });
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
