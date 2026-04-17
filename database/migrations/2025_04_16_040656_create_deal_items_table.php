<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDealItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('deal_items', function (Blueprint $table) {
            // Primary keys
            $table->string('deal_id', 36);
            $table->unsignedBigInteger('item_id');
            $table->primary(['deal_id', 'item_id']);

            // Item details
            $table->string('sku', 255)->nullable();
            $table->string('title', 255)->nullable();
            // $table->integer('cost')->nullable();
            $table->decimal('cost', 10, 2)->nullable();
            $table->integer('inventory')->nullable();
            $table->integer('totalCost')->nullable();
            $table->boolean('canBeDeleted')->nullable();
            $table->boolean('doubleVerify')->nullable();
            $table->boolean('serialRequired')->nullable();
            $table->boolean('sellercloudSerialRequired')->nullable();
            // $table->text('images')->nullable();
            $table->string('images')->nullable();
            $table->string('upc', 255)->nullable();
            $table->text('upcLink')->nullable();
            $table->string('model', 255)->nullable();
            $table->string('partNumber', 255)->nullable();
            $table->string('brand', 255)->nullable();
            $table->string('asin', 255)->nullable();
            $table->integer('requiredSerialLength')->nullable();
            $table->text('description')->nullable();
            $table->string('color', 255)->nullable();
            $table->string('dimension', 255)->nullable();
            $table->integer('weight')->nullable();
            $table->integer('price')->nullable();
            // $table->integer('calculatedCost')->nullable();
            $table->decimal('calculatedCost', 10, 2)->nullable();
            $table->timestamp('calculatedCostAt')->nullable();
            // $table->integer('commission')->nullable();
            $table->decimal('commission', 10, 2)->nullable();
            $table->integer('boxQuantity')->nullable();
            $table->integer('boxWeight')->nullable();
            $table->tinyInteger('status')->nullable();
            $table->boolean('sync')->nullable();
            $table->timestamp('receiveByDate')->nullable();
            $table->string('capacity', 50)->nullable();
            $table->string('maxQuantity', 50)->nullable();
            $table->boolean('is_selected')->default(0);
            $table->timestamps();

            // Foreign keys
            $table->foreign('deal_id')
                  ->references('deal_id')
                  ->on('deals')
                  ->onDelete('cascade');
                  
            $table->foreign('item_id')
                  ->references('id')
                  ->on('items')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('deal_items');
    }
}



// use Illuminate\Database\Migrations\Migration;
// use Illuminate\Database\Schema\Blueprint;
// use Illuminate\Support\Facades\Schema;

// class CreateDealItemsTable extends Migration
// {
//     /**
//      * Run the migrations.
//      *
//      * @return void
//      */
//     public function up()
//     {
//         Schema::create('deal_items', function (Blueprint $table) {
//             // Primary keys
//             $table->string('deal_id', 36);
//             $table->unsignedBigInteger('item_id');
//             $table->primary(['deal_id', 'item_id']);

//             // Item details
//             $table->string('sku', 255)->nullable();
//             $table->string('title', 255)->nullable();
//             $table->integer('cost')->nullable();
//             $table->integer('inventory')->nullable();
//             $table->integer('totalCost')->nullable();
//             $table->boolean('canBeDeleted')->nullable();
//             $table->boolean('doubleVerify')->nullable();
//             $table->boolean('serialRequired')->nullable();
//             $table->boolean('sellercloudSerialRequired')->nullable();
//             // $table->text('images')->nullable();
//             $table->string('images')->nullable();
//             $table->string('upc', 255)->nullable();
//             $table->text('upcLink')->nullable();
//             $table->string('model', 255)->nullable();
//             $table->string('partNumber', 255)->nullable();
//             $table->string('brand', 255)->nullable();
//             $table->string('asin', 255)->nullable();
//             $table->integer('requiredSerialLength')->nullable();
//             $table->text('description')->nullable();
//             $table->string('color', 255)->nullable();
//             $table->string('dimension', 255)->nullable();
//             $table->integer('weight')->nullable();
//             $table->integer('price')->nullable();
//             $table->integer('calculatedCost')->nullable();
//             $table->timestamp('calculatedCostAt')->nullable();
//             $table->integer('commission')->nullable();
//             $table->integer('boxQuantity')->nullable();
//             $table->integer('boxWeight')->nullable();
//             $table->tinyInteger('status')->nullable();
//             $table->boolean('sync')->nullable();
//             $table->timestamp('receiveByDate')->nullable();
//             $table->string('capacity', 50)->nullable();
//             $table->string('maxQuantity', 50)->nullable();
//             $table->boolean('is_selected')->default(0);
//             $table->timestamps();

//             // Foreign keys
//             $table->foreign('deal_id')
//                   ->references('deal_id')
//                   ->on('deals')
//                   ->onDelete('cascade');
                  
//             $table->foreign('item_id')
//                   ->references('id')
//                   ->on('items')
//                   ->onDelete('cascade');
//         });
//     }

//     /**
//      * Reverse the migrations.
//      *
//      * @return void
//      */
//     public function down()
//     {
//         Schema::dropIfExists('deal_items');
//     }
// }
