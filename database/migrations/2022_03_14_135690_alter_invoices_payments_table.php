<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use App\Models\Synchronize\SynchronizeTask;

class AlterInvoicesPaymentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     */
    public function up()
    {
        Schema::table('invoices', function($table) {
            $table->text('notes')->change();
        });

        Schema::table('payments', function($table) {
            $table->text('notes')->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('invoices', function($table) {
            $table->string('notes')->change();
        });

        Schema::table('payments', function($table) {
            $table->string('notes')->change();
        });
    }
}
