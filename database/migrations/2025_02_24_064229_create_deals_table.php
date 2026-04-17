<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('deals', function (Blueprint $table) {
            $table->id(); // Laravel default ID (Primary Key)
            $table->uuid('deal_id')->unique(); // Unique Deal ID
            $table->string('title');
            $table->decimal('cost', 10, 2);
            $table->decimal('commission', 10, 2);
            $table->boolean('in_store')->default(false);
            $table->boolean('on_sale')->default(false);
            $table->string('location')->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('deals');
    }
};
