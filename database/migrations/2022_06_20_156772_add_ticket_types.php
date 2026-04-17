<?php

use App\Models\Ticket\TicketType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddTicketTypes extends Migration {

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up() {
        DB::table('ticket_types')->insert(
                [
                    [
                        'title' => 'General Service (default)',
                        'created_at' => time(),
                        'updated_at' => time(),
                    ],
                    [
                        'title' => 'Item Damage',
                        'created_at' => time(),
                        'updated_at' => time(),
                    ],
                    [
                        'title' => 'Item Missing',
                        'created_at' => time(),
                        'updated_at' => time(),
                    ],
                    [
                        'title' => 'Wrong Item Received',
                        'created_at' => time(),
                        'updated_at' => time(),
                    ],
                    [
                        'title' => 'Item Not Active',
                        'created_at' => time(),
                        'updated_at' => time(),
                    ],
                    [
                        'title' => 'Request Shipping Label',
                        'created_at' => time(),
                        'updated_at' => time(),
                    ],
                    [
                        'title' => 'Coin Shipping Label Request',
                        'created_at' => time(),
                        'updated_at' => time(),
                    ],
                    [
                        'title' => 'Coin Questions',
                        'created_at' => time(),
                        'updated_at' => time(),
                    ],
                    [
                        'title' => 'Receipt Issue',
                        'created_at' => time(),
                        'updated_at' => time(),
                    ],
                    [
                        'title' => 'Commission Update',
                        'created_at' => time(),
                        'updated_at' => time(),
                    ],
                    [
                        'title' => 'Check',
                        'created_at' => time(),
                        'updated_at' => time(),
                    ],
                    [
                        'title' => 'ACH',
                        'created_at' => time(),
                        'updated_at' => time(),
                    ],
                    [
                        'title' => 'Add to Whatsapp',
                        'created_at' => time(),
                        'updated_at' => time(),
                    ],
                ]
        );
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down() {
        try {
            $data = [
                'General Service (default)',
                'Item Damage',
                'Item Missing',
                'Wrong Item Received',
                'Item Not Active',
                'Request Shipping Label',
                'Coin Shipping Label Request',
                'Coin Questions',
                'Receipt Issue',
                'Commission Update',
                'Check',
                'ACH',
                'Add to Whatsapp',
            ];
            foreach ($data as $title) {
                $model = TicketType::where('title', $title)->first();
                if ($model) {
                    $model->delete();
                }
            }
        } catch (\Exception $ex) {

        }
    }

}
