<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddUpcAndModelToDealItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('deal_items', function (Blueprint $table) {
            $table->string('upc')->nullable()->after('deal_id');
            $table->string('model')->nullable()->after('upc');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('deal_items', function (Blueprint $table) {
            $table->dropColumn('upc');
            $table->dropColumn('model');
        });
    }
}
