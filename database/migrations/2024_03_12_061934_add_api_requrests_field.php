<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddApiRequrestsField extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('synchronize_logs', function (Blueprint $table) {
            $table->mediumText('api_data')->nullable()->default(null)->after('stack_trace');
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
            $table->dropColumn('api_data');
        });
    }
}
