<?php

use App\Models\Ticket\TicketType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AlterTicketTypesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up() {
        Schema::table('ticket_types', function($table) {
            $table->dropColumn('is_default');
        });
        TicketType::query()->where('title', 'General Service (default)')->update(['title' => 'General Service']);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down() {
        Schema::table('ticket_types', function($table) {
            $table->tinyInteger('is_default')->after('title')->default(0);
        });
        for ($i = 1; $i < 14; $i++) {
            DB::table('ticket_types')->where('id', $i)->update(['is_default' => true]);
        }
        TicketType::query()->where('title', 'General Service')->update(['title' => 'General Service (default)']);
    }
}
