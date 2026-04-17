<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('deal_items', function (Blueprint $table) {
            $table->unsignedBigInteger('deal_id');
            $table->unsignedBigInteger('item_id');
            $table->timestamps();

            // Composite Primary Key (important for pivot uniqueness)
            $table->primary(['deal_id', 'item_id']);

            // Foreign Keys
            $table->foreign('deal_id')->references('id')->on('deals')->onDelete('cascade');
            $table->foreign('item_id')->references('id')->on('items')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('deal_items');
    }
};
