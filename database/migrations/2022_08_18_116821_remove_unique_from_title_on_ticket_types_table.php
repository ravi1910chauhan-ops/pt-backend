<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

class RemoveUniqueFromTitleOnTicketTypesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ticket_types', function ($table) {
            $table->dropUnique(['title']);
        });
    }

    public function down()
    {
        Schema::table('ticket_types', function ($table) {
            $table->unique(['title']);
        });
    }
}
