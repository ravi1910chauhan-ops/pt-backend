<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIndexesToSynchronizeLogsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('synchronize_logs', function (Blueprint $table) {
            // Create indexes
            $table->index('entity_id');
            $table->index('entity_type');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('synchronize_logs', function (Blueprint $table) {
            $table->dropIndex(['entity_id']);
            $table->dropIndex(['entity_type']);
            $table->dropIndex(['status']);
        });
    }
}
