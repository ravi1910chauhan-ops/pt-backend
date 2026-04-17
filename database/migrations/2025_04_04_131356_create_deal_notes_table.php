<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDealNotesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('deal_notes', function (Blueprint $table) {
            $table->id();

            // Foreign key to the deals table
            $table->unsignedBigInteger('deal_id');
            $table->text('note')->nullable();

            $table->timestamps();

            // Define the foreign key constraint
            $table->foreign('deal_id')->references('id')->on('deals')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('deal_notes');
    }
}
