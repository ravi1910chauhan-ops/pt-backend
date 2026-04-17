<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class AlterTickets4Table extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tickets', function($table) {
            if (DB::getDriverName() !== 'sqlite') {
                $table->dropForeign(['type_id']);
            }
        });
        Schema::table('tickets', function($table) {
            $table->dropColumn('type_id');
        });
        Schema::create('ticket_type_relations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('ticket_id');
            $table->unsignedBigInteger('ticket_type_id');
            $table->foreign('ticket_type_id')->references('id')->on('ticket_types')->cascadeOnUpdate()->cascadeOnDelete();
            $table->unsignedInteger('created_at')->nullable();
            $table->unsignedInteger('updated_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tickets', function($table) {
            $table->unsignedBigInteger('type_id');
            $table->foreign('type_id')->references('id')->on('ticket_types')->cascadeOnUpdate()->cascadeOnDelete();
        });
        Schema::dropIfExists('ticket_type_relations');
    }
}
