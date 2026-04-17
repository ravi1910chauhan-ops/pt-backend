<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateScLogsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('synchronize_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('entity_id');
            $table->tinyInteger('entity')->nullable();
            $table->tinyInteger('status')->nullable();
            $table->tinyInteger('sync')->nullable();
            $table->tinyInteger('method')->nullable();
            $table->text('info');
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
        Schema::dropIfExists('synchronize_logs');
    }
}
