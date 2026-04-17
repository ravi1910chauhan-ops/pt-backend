<?php

use Illuminate\Database\Migrations\Migration;

class AlterSellercloudSerialRequiredInItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // sqllite do not support modify column so - previous migration is changed instead
        // 2024_01_11_075325_add_sellercloud_serial_required_to_items_table.php
        if (!App::runningUnitTests()) {
            DB::statement("ALTER TABLE items MODIFY COLUMN sellercloud_serial_required TINYINT(1) NOT NULL DEFAULT 1");
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (!App::runningUnitTests()) {
            DB::statement("ALTER TABLE items MODIFY COLUMN sellercloud_serial_required TINYINT(1) NOT NULL DEFAULT 0");
        }
    }
}
