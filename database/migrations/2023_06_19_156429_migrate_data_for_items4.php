<?php

use Illuminate\Database\Migrations\Migration;

class MigrateDataForItems4 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
//        $query = Item::query();
//        $i=0;
//        foreach ($query->lazy(100) as $item) {
//            $item->total_cost = $item->getTotalCost();
//            $item->can_be_deleted = $item->canBeDeleted();
//            $item->unsetEventDispatcher();
//            $item->update([
//                'total_cost' => $item->total_cost,
//                'can_be_deleted' => $item->can_be_deleted,
//            ]);
//
//            if ($i == 0) {
//                flush();
//            }
//            $i++;
//        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {

    }
}
