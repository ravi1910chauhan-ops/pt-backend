<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDealCommitmentsTable extends Migration
{
    public function up()
    {
        Schema::create('deal_commitments', function (Blueprint $table) {
            $table->id();
            $table->string('deal_id');
            $table->unsignedBigInteger('user_id');
            $table->dateTime('committed_at');
            $table->dateTime('updated_at')->nullable();
            $table->foreign('deal_id')->references('deal_id')->on('deals')->onDelete('cascade');
            $table->foreign('user_id')->references('uid')->on('users')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('deal_commitments');
    }
}