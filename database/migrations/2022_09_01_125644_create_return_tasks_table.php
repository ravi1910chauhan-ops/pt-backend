<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReturnTasksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('return_tasks', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('receipt_id');
            $table->foreign('receipt_id')->references('id')->on('receipts')->cascadeOnUpdate()->cascadeOnDelete();
            $table->unsignedBigInteger('tracking_id')->nullable();
            $table->foreign('tracking_id')->references('id')->on('tracking_numbers')->cascadeOnUpdate()->cascadeOnDelete();
            $table->unsignedBigInteger('ticket_id')->nullable();
            $table->foreign('ticket_id')->references('id')->on('tickets')->cascadeOnUpdate()->cascadeOnDelete();
            $table->unsignedBigInteger('warehouse_id')->nullable();
            $table->foreign('warehouse_id')->references('id')->on('warehouses')->cascadeOnUpdate()->cascadeOnDelete();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->foreign('created_by')->references('id')->on('users')->cascadeOnUpdate()->cascadeOnDelete();
            $table->tinyInteger('status');
            $table->text('notes')->nullable();
            $table->unsignedInteger('created_at')->nullable();
            $table->unsignedInteger('updated_at')->nullable();
            $table->unsignedInteger('deleted_at')->nullable();
        });

        Schema::create('return_task_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('return_task_id');
            $table->foreign('return_task_id')->references('id')->on('return_tasks')->cascadeOnUpdate()->cascadeOnDelete();
            $table->unsignedBigInteger('item_id')->nullable();
            $table->foreign('item_id')->references('id')->on('items')->cascadeOnUpdate()->cascadeOnDelete();
            $table->integer('quantity');
            $table->tinyInteger('type');
            $table->string('description')->nullable();
            $table->unsignedInteger('created_at')->nullable();
            $table->unsignedInteger('updated_at')->nullable();
            $table->unsignedInteger('deleted_at')->nullable();
        });

        Schema::create('return_task_item_serials', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('return_task_item_id')->nullable();
            $table->foreign('return_task_item_id')->references('id')->on('return_task_items')->cascadeOnUpdate()->cascadeOnDelete();
            $table->string('serial');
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
        Schema::dropIfExists('return_task_item_serials');
        Schema::dropIfExists('return_task_items');
        Schema::dropIfExists('return_tasks');
    }
}
