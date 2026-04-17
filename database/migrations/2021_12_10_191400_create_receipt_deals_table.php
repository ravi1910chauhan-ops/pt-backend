<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReceiptDealsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('receipt_deals', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('receipt_id');
            $table->foreign('receipt_id')->references('id')->on('receipts')->cascadeOnUpdate()->cascadeOnDelete();

            $table->string('deal_id');
            $table->foreign('deal_id')->references('deal_id')->on('deals')->cascadeOnUpdate()->cascadeOnDelete();

            $table->string('title')->nullable();
            $table->string('image')->nullable();
            $table->decimal('cost', 10, 2)->default(0.00);
            $table->decimal('commission', 10, 2)->default(0.00);

            // $table->double('cost', 15, 8)->default(0);
            // $table->double('commission', 15, 8)->default(0);

            // timestamps as integers (to match your schema)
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
        Schema::dropIfExists('receipt_deals');
    }
}
