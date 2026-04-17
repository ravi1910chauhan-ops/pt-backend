<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

class ChangeReceiptSyncFields extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('receipts', function ($table) {
            $table->dropColumn('sync_required');
        });

        Schema::table('receipts', function ($table) {
            $table->dropColumn('sync_fields');
        });
        Schema::table('receipts', function ($table) {
            $table->tinyInteger('sync_status')->notNull()->default(1)->after('sync_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
