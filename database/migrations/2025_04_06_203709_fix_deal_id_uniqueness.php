<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class FixDealIdUniqueness extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('deals', function (Blueprint $table) {
            // Drop the unique index on deal_id if it exists
            $sm = Schema::getConnection()->getDoctrineSchemaManager();
            $indexes = $sm->listTableIndexes('deals');
            
            if (array_key_exists('deals_deal_id_unique', $indexes)) {
                $table->dropUnique('deals_deal_id_unique');
            }
            
            // Create a non-unique index instead
            $table->index('deal_id', 'deals_deal_id_index');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('deals', function (Blueprint $table) {
            // Drop the non-unique index
            $table->dropIndex('deals_deal_id_index');
            
            // Recreate the unique index
            $table->unique('deal_id', 'deals_deal_id_unique');
        });
    }
}