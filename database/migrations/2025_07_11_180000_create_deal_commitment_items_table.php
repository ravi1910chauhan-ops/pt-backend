<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDealCommitmentItemsTable extends Migration
{
    public function up()
    {
        Schema::create('deal_commitment_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('commitment_id');
            $table->unsignedBigInteger('deal_item_id');
            $table->string('commit_deal_id');
            $table->unsignedInteger('commit_qty')->default(0);
            $table->unsignedInteger('receive_qty')->default(0);
            $table->unsignedBigInteger('user_id')->nullable()->after('commit_qty');
            $table->timestamps();

            $table->foreign('commitment_id')->references('id')->on('deal_commitments')->onDelete('cascade');
            $table->foreign('commit_deal_id')->references('deal_id')->on('deal_items')->onDelete('cascade');
            $table->foreign('deal_item_id')->references('id')->on('deal_items')->onDelete('cascade');
            $table->foreign('user_id')->references('uid')->on('users')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('deal_commitment_items');
    }
}
