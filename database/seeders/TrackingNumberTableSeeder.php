<?php

namespace Database\Seeders;

use App\Models\TrackingNumber\TrackingNumber;
use Illuminate\Database\Seeder;

class TrackingNumberTableSeeder extends Seeder
{

    public const TRACKING_NUMBER_1 = 1;
    public const TRACKING_NUMBER_2 = 2;
    public const TRACKING_NUMBER_3 = 3;
    public const TRACKING_NUMBER_4 = 4;
    public const TRACKING_NUMBER_5 = 5;
    public const TRACKING_NUMBER_6 = 6;

    public const TRACKING_NUMBER_VALUE_1 = '404504820445';
    public const TRACKING_NUMBER_VALUE_2 = '604504820498';
    public const TRACKING_NUMBER_VALUE_3 = '204504820490';
    public const TRACKING_NUMBER_VALUE_4 = '204504820484';
    public const TRACKING_NUMBER_VALUE_5 = 'UB209300714LV';
    public const TRACKING_NUMBER_VALUE_6 = '204504820492';


    public const TRACKING_NUMBERS = [
        self::TRACKING_NUMBER_1,
        self::TRACKING_NUMBER_2,
        self::TRACKING_NUMBER_3,
        self::TRACKING_NUMBER_4,
        self::TRACKING_NUMBER_5,
        self::TRACKING_NUMBER_6,
    ];

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
            TrackingNumber::create([
                'id' => self::TRACKING_NUMBER_1,
                'tracking_number' => '204504820490',
                'received' => 0,
                'verified' => 0,
                'errors' => 0,
                'reward' => 0,
                'rejected' => 0,
                'notes' => null,
                'potential_couriers' => '[568, 775, 565, 146, 27]',
                'courier_id' => '568',
                'created_by' => UsersTableSeeder::USER_BUYER,
                'created_by_buyer' => true,
                'created_at' => time(),
                'updated_at' => time(),
            ]);

            TrackingNumber::create([
                'id' => self::TRACKING_NUMBER_2,
                'tracking_number' => '604504820498',
                'received' => 0,
                'verified' => 0,
                'errors' => 0,
                'reward' => 0,
                'rejected' => 0,
                'notes' => null,
                'potential_couriers' => '[3, 565, 48, 65]',
                'courier_id' => '3',
                'created_by' => UsersTableSeeder::USER_BUYER,
                'created_by_buyer' => true,
                'created_at' => time(),
                'updated_at' => time(),
            ]);

            TrackingNumber::create([
                'id' => self::TRACKING_NUMBER_3,
                'tracking_number' => '404504820445',
                'received' => 0,
                'verified' => 0,
                'errors' => 0,
                'reward' => 0,
                'rejected' => 0,
                'notes' => null,
                'potential_couriers' => '[565, 882]',
                'courier_id' => '565',
                'created_by' => UsersTableSeeder::USER_BUYER_1,
                'created_by_buyer' => true,
                'created_at' => time(),
                'updated_at' => time(),
            ]);

            TrackingNumber::create([
                'id' => self::TRACKING_NUMBER_4,
                'tracking_number' => '9361289733008699505135',
                'received' => 0,
                'verified' => 0,
                'errors' => 0,
                'reward' => 0,
                'rejected' => 0,
                'notes' => null,
                'potential_couriers' => '[11]',
                'courier_id' => '11',
                'created_by' => UsersTableSeeder::USER_BUYER_1,
                'created_by_buyer' => true,
                'created_at' => time(),
                'updated_at' => time(),
            ]);

            TrackingNumber::create([
                'id' => self::TRACKING_NUMBER_5,
                'tracking_number' => '9361289733008651020553',
                'received' => 0,
                'verified' => 0,
                'errors' => 0,
                'reward' => 0,
                'rejected' => 0,
                'notes' => null,
                'potential_couriers' => '[11]',
                'courier_id' => '11',
                'created_by' => UsersTableSeeder::USER_BUYER_2,
                'created_by_buyer' => true,
                'created_at' => time(),
                'updated_at' => time(),
            ]);

            TrackingNumber::create([
                'id' => self::TRACKING_NUMBER_6,
                'tracking_number' => 'LX123456789CN',
                'received' => 0,
                'verified' => 0,
                'errors' => 0,
                'reward' => 0,
                'rejected' => 0,
                'notes' => null,
                'potential_couriers' => '[91, 5, 6]',
                'courier_id' => '91',
                'created_by' => UsersTableSeeder::USER_BUYER_2,
                'created_by_buyer' => true,
                'created_at' => time(),
                'updated_at' => time(),
            ]);
    }
}
