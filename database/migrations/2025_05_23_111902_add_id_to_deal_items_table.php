<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class FixDealItemsTableSchema2025 extends Migration
{
    public function up()
    {
        Schema::table('deal_items', function (Blueprint $table) {
            // Rename totalCost to total_cost
            if (Schema::hasColumn('deal_items', 'totalCost')) {
                $table->renameColumn('totalCost', 'total_cost');
            }
            // Change images to json
            if (Schema::hasColumn('deal_items', 'images')) {
                $table->json('images')->nullable()->change();
            }
            // Change capacity to integer
            if (Schema::hasColumn('deal_items', 'capacity')) {
                $table->integer('capacity')->nullable()->change();
            }
            // Rename maxQuantity to max_quantity and change to integer
            if (Schema::hasColumn('deal_items', 'maxQuantity')) {
                $table->renameColumn('maxQuantity', 'max_quantity');
                $table->integer('max_quantity')->nullable()->change();
            }
            // Ensure item_id is nullable
            if (Schema::hasColumn('deal_items', 'item_id')) {
                $table->unsignedBigInteger('item_id')->nullable()->change();
            }
        });
    }

    public function down()
    {
        Schema::table('deal_items', function (Blueprint $table) {
            if (Schema::hasColumn('deal_items', 'total_cost')) {
                $table->renameColumn('total_cost', 'totalCost');
            }
            if (Schema::hasColumn('deal_items', 'images')) {
                $table->text('images')->nullable()->change();
            }
            if (Schema::hasColumn('deal_items', 'capacity')) {
                $table->string('capacity', 255)->nullable()->change();
            }
            if (Schema::hasColumn('deal_items', 'max_quantity')) {
                $table->renameColumn('max_quantity', 'maxQuantity');
                $table->string('maxQuantity', 255)->nullable()->change();
            }
        });
    }
}