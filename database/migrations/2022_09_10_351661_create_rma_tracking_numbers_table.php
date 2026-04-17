<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRmaTrackingNumbersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('rma_tracking_numbers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('return_task_id')->nullable();
            $table->foreign('return_task_id')->references('id')->on('return_tasks')->cascadeOnUpdate()->cascadeOnDelete();
            $table->string('tracking_number')->unique();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->foreign('created_by')->references('id')->on('users')->cascadeOnUpdate()->cascadeOnDelete();
            $table->unsignedInteger('created_at')->nullable();
            $table->unsignedInteger('updated_at')->nullable();
            $table->unsignedInteger('deleted_at')->nullable();
        });

        Schema::create('rma_tracking_number_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('rma_tracking_id')->nullable();
            $table->foreign('rma_tracking_id')->references('id')->on('rma_tracking_numbers')->cascadeOnUpdate()->cascadeOnDelete();
            $table->unsignedBigInteger('return_item_id')->nullable();
            $table->foreign('return_item_id')->references('id')->on('return_task_items')->cascadeOnUpdate()->cascadeOnDelete();
            $table->unsignedBigInteger('return_serial_id')->nullable();
            $table->foreign('return_serial_id')->references('id')->on('return_task_item_serials')->cascadeOnUpdate()->cascadeOnDelete();
            $table->integer('quantity');
            $table->unsignedInteger('created_at')->nullable();
            $table->unsignedInteger('updated_at')->nullable();
            $table->unsignedInteger('deleted_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('rma_tracking_number_items');
        Schema::dropIfExists('rma_tracking_numbers');
    }
}
