<?php

use App\Models\Warehouse\Warehouse;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWarehousesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('warehouses', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('warehouse_id')->unique()->nullable();
            $table->boolean('wholesale')->default(false);
            $table->boolean('default')->default(false);
            $table->boolean('private')->default(false);
            $table->boolean('virtual')->default(false);
            $table->boolean('default_wholesale')->default(false);
            $table->string('address');
            $table->string('address2')->nullable();
            $table->string('apt')->nullable();
            $table->string('city');
            $table->string('state', 2);
            $table->string('country', 2);
            $table->string('zip');
            $table->integer('total_items')->nullable();
            $table->decimal('total_cost', 30, 8)->nullable();
            $table->tinyInteger('status')->default(Warehouse::STATUS_ENABLED);
            $table->unsignedBigInteger('created_at')->nullable();
            $table->unsignedBigInteger('updated_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('warehouses');
    }
}
