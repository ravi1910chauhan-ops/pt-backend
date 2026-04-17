<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ModifyInvoicesTableSyncLastUpdated extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropColumn('sync_last_updated');
        });

        Schema::table('invoices', function (Blueprint $table) {
            // made string and not datetime on purpuse in order to store exactly the same as on sellercloud
            $table->string('sync_last_updated')->nullable()->after('sync_status');
        });

        Schema::table('synchronize_logs', function (Blueprint $table) {
            $table->dropColumn('sync');
        });

        Schema::table('synchronize_logs', function (Blueprint $table) {
            $table->renameColumn('entity', 'entity_type');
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
