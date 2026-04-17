<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RenameIsActiveToActiveInDealsTable extends Migration
{
    public function up()
    {
        Schema::table('deals', function (Blueprint $table) {
            $table->renameColumn('is_active', 'active');
        });
    }

    public function down()
    {
        Schema::table('deals', function (Blueprint $table) {
            $table->renameColumn('active', 'is_active');
        });
    }
}
