<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLogActionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('log_actions', function (Blueprint $table) {
            $table->id();
            $table->string('request_method');
            $table->text('request_url');
            $table->text('request_body')->nullable();
            $table->string('event_entity_type')->nullable();
            $table->unsignedBigInteger('event_entity_id')->nullable();
            $table->integer('request_user_id')->nullable();
            $table->integer('event_user_id')->nullable();
            $table->text('entity_before_request')->nullable();
            $table->text('entity_after_request')->nullable();
            $table->text('entity_diff')->nullable();
            $table->double('event_user_balance_before', 30, 8)->nullable();
            $table->double('event_user_balance_after', 30, 8)->nullable();
            $table->string('event_triggered')->nullable();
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
        Schema::dropIfExists('log_actions');
    }
}
