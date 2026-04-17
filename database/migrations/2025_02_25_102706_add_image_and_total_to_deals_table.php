<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('deals', function (Blueprint $table) {
            $table->string('image')->nullable()->after('location'); // Adding image column
            $table->decimal('total', 10, 2)->nullable()->after('commission'); // Adding total column
        });
    }

    public function down()
    {
        Schema::table('deals', function (Blueprint $table) {
            $table->dropColumn(['image', 'total']);
        });
    }
};
