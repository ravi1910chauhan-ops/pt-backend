<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RemoveTrackingIdFromReturnTask extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // sqlite does not support foreign key dropping
        if (!App::runningUnitTests()) {
            Schema::table('return_tasks', function (Blueprint $table) {
                $table->dropForeign('return_tasks_tracking_id_foreign');
            });
        }
        Schema::table('return_tasks', function (Blueprint $table) {
            $table->dropColumn('tracking_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('return_task', function (Blueprint $table) {
            //
        });
    }
}
