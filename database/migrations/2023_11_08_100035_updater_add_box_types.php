<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;

class UpdaterAddBoxTypes extends Migration
{
    /**
     * This updater migration could be deleted later after prod bd will be migrated to it
     *
     * @return void
     */
    public function up()
    {
        if (!App::runningUnitTests()) {
            $data = [
                [
                    'name' => '206S',
                    'length' => '20',
                    'width' => '14',
                    'height' => '7',
                    'created_at' => time(),
                    'updated_at' => time()
                ],
                [
                    'name' => 'Box 1064',
                    'length' => '10',
                    'width' => '6',
                    'height' => '4',
                    'created_at' => time(),
                    'updated_at' => time()
                ],
                [
                    'name' => 'Box 1264',
                    'length' => '12',
                    'width' => '6',
                    'height' => '4',
                    'created_at' => time(),
                    'updated_at' => time()
                ],
                [
                    'name' => 'Box 1266',
                    'length' => '12',
                    'width' => '6',
                    'height' => '6',
                    'created_at' => time(),
                    'updated_at' => time()
                ],
                [
                    'name' => 'Box 14-6',
                    'length' => '14',
                    'width' => '7',
                    'height' => '11',
                    'created_at' => time(),
                    'updated_at' => time()
                ],
                [
                    'name' => 'Box 18',
                    'length' => '8',
                    'width' => '7',
                    'height' => '5',
                    'created_at' => time(),
                    'updated_at' => time()
                ],
                [
                    'name' => 'Box 18144',
                    'length' => '18',
                    'width' => '14',
                    'height' => '4',
                    'created_at' => time(),
                    'updated_at' => time()
                ],
                [
                    'name' => 'Box 206S',
                    'length' => '22',
                    'width' => '15',
                    'height' => '4',
                    'created_at' => time(),
                    'updated_at' => time()
                ],
                [
                    'name' => 'Box 22154',
                    'length' => '22',
                    'width' => '15',
                    'height' => '4',
                    'created_at' => time(),
                    'updated_at' => time()
                ],
                [
                    'name' => 'Box 24',
                    'length' => '10',
                    'width' => '8',
                    'height' => '6',
                    'created_at' => time(),
                    'updated_at' => time()
                ],
                [
                    'name' => 'Box 28',
                    'length' => '12',
                    'width' => '10',
                    'height' => '6.5',
                    'created_at' => time(),
                    'updated_at' => time()
                ],
                [
                    'name' => 'Box 30',
                    'length' => '12',
                    'width' => '10',
                    'height' => '8',
                    'created_at' => time(),
                    'updated_at' => time()
                ],
                [
                    'name' => 'Box 34',
                    'length' => '14',
                    'width' => '8',
                    'height' => '12',
                    'created_at' => time(),
                    'updated_at' => time()
                ],
                [
                    'name' => 'Box 35503',
                    'length' => '18',
                    'width' => '14',
                    'height' => '4',
                    'created_at' => time(),
                    'updated_at' => time()
                ],
                [
                    'name' => 'Box 36',
                    'length' => '16',
                    'width' => '12',
                    'height' => '8',
                    'created_at' => time(),
                    'updated_at' => time()
                ],
                [
                    'name' => 'Box 38',
                    'length' => '16',
                    'width' => '12',
                    'height' => '10',
                    'created_at' => time(),
                    'updated_at' => time()
                ],
                [
                    'name' => 'Box 42',
                    'length' => '18',
                    'width' => '14',
                    'height' => '10',
                    'created_at' => time(),
                    'updated_at' => time()
                ],
                [
                    'name' => 'Box 48',
                    'length' => '18',
                    'width' => '16',
                    'height' => '14',
                    'created_at' => time(),
                    'updated_at' => time()
                ],
                [
                    'name' => 'Box 54',
                    'length' => '20',
                    'width' => '18',
                    'height' => '16',
                    'created_at' => time(),
                    'updated_at' => time()
                ],
                [
                    'name' => 'Box 58',
                    'length' => '24',
                    'width' => '18',
                    'height' => '16',
                    'created_at' => time(),
                    'updated_at' => time()
                ],
                [
                    'name' => 'Box 62',
                    'length' => '24',
                    'width' => '20',
                    'height' => '18',
                    'created_at' => time(),
                    'updated_at' => time()
                ],

                [
                    'name' => 'Box FS-211',
                    'length' => '8',
                    'width' => '6',
                    'height' => '5',
                    'created_at' => time(),
                    'updated_at' => time()
                ],
                [
                    'name' => 'Box FS-401',
                    'length' => '16.5',
                    'width' => '14',
                    'height' => '12.5',
                    'created_at' => time(),
                    'updated_at' => time()
                ],
                [
                    'name' => 'Box S-16517',
                    'length' => '16',
                    'width' => '12',
                    'height' => '10',
                    'created_at' => time(),
                    'updated_at' => time()
                ],
                [
                    'name' => 'Box S-18369',
                    'length' => '26',
                    'width' => '17',
                    'height' => '15',
                    'created_at' => time(),
                    'updated_at' => time()
                ],
                [
                    'name' => 'Box S-21538',
                    'length' => '18',
                    'width' => '16',
                    'height' => '14',
                    'created_at' => time(),
                    'updated_at' => time()
                ],
                [
                    'name' => 'Box S-22584',
                    'length' => '22',
                    'width' => '15',
                    'height' => '15',
                    'created_at' => time(),
                    'updated_at' => time()
                ],
                [
                    'name' => 'Box S-22642',
                    'length' => '18',
                    'width' => '14',
                    'height' => '4',
                    'created_at' => time(),
                    'updated_at' => time()
                ],
                [
                    'name' => 'Box SL250',
                    'length' => '18.5',
                    'width' => '14.25',
                    'height' => '5.5',
                    'created_at' => time(),
                    'updated_at' => time()
                ],
                [
                    'name' => 'Box T42DW',
                    'length' => '18',
                    'width' => '14',
                    'height' => '10',
                    'created_at' => time(),
                    'updated_at' => time()
                ],
                [
                    'name' => 'Box T44',
                    'length' => '18',
                    'width' => '14',
                    'height' => '12',
                    'created_at' => time(),
                    'updated_at' => time()
                ],
                [
                    'name' => 'Box T44DW',
                    'length' => '18',
                    'width' => '14',
                    'height' => '12',
                    'created_at' => time(),
                    'updated_at' => time()
                ],
                [
                    'name' => 'Box T46',
                    'length' => '18',
                    'width' => '14',
                    'height' => '14',
                    'created_at' => time(),
                    'updated_at' => time()
                ],
                [
                    'name' => 'Box T50DW',
                    'length' => '20',
                    'width' => '16',
                    'height' => '14',
                    'created_at' => time(),
                    'updated_at' => time()
                ],
                [
                    'name' => 'Box T60',
                    'length' => '24',
                    'width' => '18',
                    'height' => '18',
                    'created_at' => time(),
                    'updated_at' => time()
                ],
                [
                    'name' => 'Box T67',
                    'length' => '24',
                    'width' => '20',
                    'height' => '23',
                    'created_at' => time(),
                    'updated_at' => time()
                ],
                [
                    'name' => 'SL250',
                    'length' => '19',
                    'width' => '14',
                    'height' => '6',
                    'created_at' => time(),
                    'updated_at' => time()
                ],
            ];

            DB::table('box_types')->insert($data);
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
