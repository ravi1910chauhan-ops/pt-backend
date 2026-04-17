<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTrackingNumbersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tracking_numbers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('courier_id')->nullable();
            $table->unsignedBigInteger('receipt_id')->nullable();
            $table->foreign('receipt_id')->references('id')->on('receipts')->cascadeOnUpdate()->cascadeOnDelete();
            $table->string('tracking_number')->unique();
            $table->boolean('received')->default(false);
            $table->boolean('verified')->default(false);
            $table->boolean('errors')->default(false);
            $table->boolean('reward')->default(false);
            $table->boolean('rejected')->default(false);
            $table->text('notes')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->string('order_number')->nullable();
            $table->decimal('order_amount', 30, 8)->nullable();
            $table->json('potential_couriers')->nullable();
            $table->boolean('verified_in_service')->default(false);
            $table->boolean('created_by_buyer')->default(false);
            $table->foreign('created_by')->references('id')->on('users')->cascadeOnUpdate()->cascadeOnDelete();
            $table->unsignedInteger('shipping_date')->nullable();
            $table->unsignedInteger('received_date')->nullable();
            $table->unsignedInteger('delivered_date')->nullable();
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
        Schema::dropIfExists('tracking_numbers');
    }
}
