<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSyncStatusToItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('items', function (Blueprint $table) {
            $table->tinyInteger('sync_images_status')->notNull()->default(1)->after('sync_id');
            $table->tinyInteger('sync_status')->notNull()->default(1)->after('sync_id');
            $table->index('sync_status');
        });

        Schema::table('receipts', function (Blueprint $table) {
            $table->index('sync_status');
        });
    }


    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('items', function (Blueprint $table) {
            //
        });
    }
}
