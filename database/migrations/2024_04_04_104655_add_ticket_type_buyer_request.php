<?php

use Illuminate\Database\Migrations\Migration;

class AddTicketTypeBuyerRequest extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::table('ticket_types')->insert(
            [
                [
                    'title' => 'Buyer Request',
                    'is_used' => 1,
                    'created_at' => time(),
                    'updated_at' => time(),
                ],
            ]
        );
    }
}
