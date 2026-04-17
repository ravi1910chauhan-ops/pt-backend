<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Item\Item;

class CreateItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('items', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->string('sku', 40)->unique();
            $table->string('title')->unique();
            $table->decimal('cost', 30, 8)->nullable();
            $table->string('upc', 12)->unique()->nullable();
            $table->string('image_link')->nullable();
            $table->boolean('double_verify')->default(false);
            $table->boolean('serial_required')->default(false);
            $table->string('upc_url')->nullable();
            $table->boolean('exists_on_upc_db')->default(false);
            $table->string('model', 55)->nullable();
            $table->string('part_number', 55)->nullable();
            $table->string('brand', 55)->nullable();
            $table->string('asin', 55)->nullable();
            $table->integer('required_serial_length')->nullable();
            $table->text('description')->nullable();
            $table->string('color', 55)->nullable();
            $table->string('dimension', 55)->nullable();
            $table->double('weight')->nullable();
            $table->decimal('price', 30, 8)->nullable();
            $table->double('commission', 30, 8)->nullable();
            $table->integer('box_quantity')->nullable();
            $table->double('box_weight')->nullable();
            $table->double('shipping_length')->nullable();
            $table->double('shipping_width')->nullable();
            $table->double('shipping_height')->nullable();
            $table->double('shipping_weight')->nullable();
            $table->tinyInteger('status')->default(Item::STATUS_ENABLED);
            $table->boolean('created_in_receipt')->default(0);
            // $table->unsignedBigInteger('created_at')->nullable();
            // $table->unsignedBigInteger('updated_at')->nullable();
            // $table->timestamps();
            $table->timestamp('created_at')->nullable()->default(null);
            $table->timestamp('updated_at')->nullable()->default(null);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('items');
    }
}
