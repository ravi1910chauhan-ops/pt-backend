<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Faker\Provider\en_US\Company;
use Faker\Provider\en_US\Person;
use Faker\Provider\en_US\Address;
use Faker\Provider\en_US\PhoneNumber;
use Faker\Provider\en_US\Text;
use Faker\Generator as Faker;
use Illuminate\Support\Facades\App;
use Database\Seeders\TicketTypeTableSeeder;
use Database\Seeders\TicketTableSeeder;
use Database\Seeders\ReturnTaskTableSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * @return \Database\Seeders\Faker
     */
    public static function createFaker(): Faker
    {
        $faker = new Faker;
        $faker->addProvider(new Company($faker));
        $faker->addProvider(new Person($faker));
        $faker->addProvider(new Address($faker));
        $faker->addProvider(new PhoneNumber($faker));
        $faker->addProvider(new Text($faker));
        return $faker;
    }

    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
//        exec('php artisan get:couriers');
        $this->call(UsersTableSeeder::class);
        $this->call(UserProfilesTableSeeder::class);
        $this->call(WarehouseTableSeeder::class);
        $this->call(UserDeviceTokensTableSeeder::class);
        if (App::runningUnitTests() || Config('app.env') === 'local' || Config('app.env') === 'testing') {
            $this->call(ItemTableSeeder::class);
            $this->call(InventoryAdjustmentTableSeeder::class);
            $this->call(SerialTableSeeder::class);
            $this->call(TrackingNumberTableSeeder::class);
            $this->call(ReceivingTableSeeder::class);
            $this->call(TransactionRewardsTableSeeder::class);
            $this->call(PaymentTableSeeder::class);
            $this->call(InvoiceTableSeeder::class);
            $this->call(BackupTaskTableSeeder::class);
            $this->call(TicketTypeTableSeeder::class);
            $this->call(TicketTableSeeder::class);
            $this->call(ReturnTaskTableSeeder::class);
        }
    }
}
