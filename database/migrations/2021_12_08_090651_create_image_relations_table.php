<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateImageRelationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('image_relations', function (Blueprint $table) {
            $table->id();
            $table->tinyInteger('model');
            $table->unsignedBigInteger('model_id');
            $table->unsignedBigInteger('image_id');
            $table->foreign('image_id')->references('id')->on('images')->cascadeOnUpdate()->cascadeOnDelete();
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
        Schema::dropIfExists('image_relations');
    }
}
