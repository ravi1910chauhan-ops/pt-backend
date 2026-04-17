<?php
namespace Database\Seeders;

use App\Models\Serial\Serial;
use Illuminate\Database\Seeder;

class SerialTableSeeder extends Seeder
{

    public const SERIAL_1 = 1;
    public const SERIAL_2 = 2;
    public const SERIAL_3 = 3;
    public const SERIAL_4 = 4;
    public const SERIAL_5 = 5;
    public const SERIAL_6 = 6;

    public const SERIAL_ITEMS = [
        self::SERIAL_1,
        self::SERIAL_2,
        self::SERIAL_3,
        self::SERIAL_4,
        self::SERIAL_5,
        self::SERIAL_6,
    ];

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
            $faker = DatabaseSeeder::createFaker();
            foreach (self::SERIAL_ITEMS as $id) {
                Serial::create([
                    'id' => $id,
                    'item_id' => array_rand(ItemTableSeeder::ITEMS) + 1,
                    'serial' => (string)$faker->unique()->randomNumber(),
                    'created_at' => time(),
                    'updated_at' => time(),
                    'created_by' => UsersTableSeeder::USER_MANAGER
                ]);
            }
    }
}
