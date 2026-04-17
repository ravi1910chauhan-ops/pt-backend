<?php

use Illuminate\Database\Migrations\Migration;

class MigrateDataForItems5 extends Migration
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
//            $item->inventory = $item->inventoryValue();
//            $item->unsetEventDispatcher();
//            $item->update([
//                'inventory' => $item->inventory,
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
