<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ChangeDecimalTypes extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::table('items')->whereNull('commission')->update(['commission' => 0]);
        DB::table('items')->whereNull('total_cost')->update(['total_cost' => 0]);
        DB::table('items')->whereNull('calculated_cost')->update(['calculated_cost' => 0]);
        DB::table('items')->whereNull('inventory')->update(['inventory' => 0]);

        DB::table('receipts')->whereNull('total_cost')->update(['total_cost' => 0]);
        DB::table('receipts')->whereNull('items_count')->update(['items_count' => 0]);
        DB::table('receipts')->whereNull('items_received_qty')->update(['items_received_qty' => 0]);
        DB::table('receipts')->whereNull('items_expected_qty')->update(['items_expected_qty' => 0]);

        DB::table('receipt_items')->whereNull('commission')->update(['commission' => 0]);
        DB::table('receipt_items')->whereNull('total_cost')->update(['total_cost' => 0]);
        DB::table('receipt_items')->whereNull('expected_qty')->update(['expected_qty' => 0]);
        DB::table('receipt_items')->whereNull('received_qty')->update(['received_qty' => 0]);

        DB::table('invoices')->whereNull('total_cost')->update(['total_cost' => 0]);
        DB::table('invoices')->whereNull('items_count')->update(['items_count' => 0]);
        DB::table('invoices')->whereNull('items_quantity')->update(['items_quantity' => 0]);

        DB::table('invoice_items')->whereNull('quantity')->update(['quantity' => 0]);

        DB::table('warehouses')->whereNull('total_items')->update(['total_items' => 0]);
        DB::table('warehouses')->whereNull('total_cost')->update(['total_cost' => 0]);

        DB::table('payments')->whereNull('amount')->update(['amount' => 0]);
        DB::table('payments')->whereNull('historical_balance')->update(['historical_balance' => 0]);

        DB::table('inventory_adjustments')->whereNull('total_cost')->update(['total_cost' => 0]);
        DB::table('inventory_adjustments')->whereNull('quantity')->update(['quantity' => 0]);
//
        DB::table('credit_charges')->whereNull('amount')->update(['amount' => 0]);
//
        DB::table('transaction_rewards')->whereNull('amount')->update(['amount' => 0]);

        DB::table('users')->whereNull('balance')->update(['balance' => 0]);


        Schema::table('items', function (Blueprint $table) {
            $table->decimal('price', 15, 2)->change();
            $table->decimal('commission', 15, 2)->default('0')->nullable(false)->change(); // not null
            $table->decimal('total_cost', 15, 2)->default('0')->nullable(false)->change(); // not null
            $table->decimal('calculated_cost', 15, 2)->default('0')->nullable(false)->change(); // not null

            $table->integer('inventory')->default('0')->nullable(false)->change(); // not null
        });

        Schema::table('receipts', function (Blueprint $table) {
            $table->decimal('total_cost', 15, 2)->default('0')->nullable(false)->change(); // not null

            $table->integer('items_count')->default('0')->nullable(false)->change(); // not null
            $table->integer('items_received_qty')->default('0')->nullable(false)->change(); // not null
            $table->integer('items_expected_qty')->default('0')->nullable(false)->change(); // not null
        });

        Schema::table('receipt_items', function (Blueprint $table) {
            $table->decimal('cost', 15, 2)->change();
            $table->decimal('commission', 15, 2)->default('0')->nullable(false)->change();
            $table->decimal('total_cost', 15, 2)->default('0')->nullable(false)->change(); // not null

            $table->integer('expected_qty')->default('0')->nullable(false)->change(); // not null
            $table->integer('received_qty')->default('0')->nullable(false)->change(); // not null
        });
//
        Schema::table('invoices', function (Blueprint $table) {
            $table->decimal('total_cost', 15, 2)->default('0')->nullable(false)->change(); // not null

            $table->integer('items_count')->default('0')->nullable(false)->change(); // not null
            $table->integer('items_quantity')->default('0')->nullable(false)->change(); // not null
        });

        Schema::table('invoice_items', function (Blueprint $table) {
            $table->decimal('price', 15, 2)->default('0')->change();

            $table->integer('quantity')->default('0')->nullable(false)->change(); // not null
        });

        Schema::table('warehouses', function (Blueprint $table) {
            $table->integer('total_items')->default('0')->nullable(false)->change(); // not null
            $table->decimal('total_cost', 15, 2)->default('0')->nullable(false)->change(); // not null
        });
//
        Schema::table('payments', function (Blueprint $table) {
            $table->decimal('amount', 15, 2)->default('0')->nullable(false)->change(); // not null
            $table->decimal('historical_balance', 15, 2)
                ->default('0')->nullable(false)->change(); // not null
        });

        Schema::table('inventory_adjustments', function (Blueprint $table) {
            $table->decimal('cost', 15, 2)->change();
            $table->decimal('total_cost', 15, 2)->default('0')->nullable(false)->change(); // not null

            $table->integer('quantity')->default('0')->nullable(false)->change(); // not null
        });

        Schema::table('credit_charges', function (Blueprint $table) {
            $table->decimal('amount', 15, 2)->default('0')->nullable(false)->change(); // not null
        });

        Schema::table('transaction_rewards', function (Blueprint $table) {
            $table->decimal('amount', 15, 2)->default('0')->nullable(false)->change(); // not null
        });

        Schema::table('users', function (Blueprint $table) {
            $table->decimal('balance', 15, 2)->default('0')->nullable(false)->change(); // not null
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
