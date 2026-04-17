<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserProfilesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
            $faker = DatabaseSeeder::createFaker();
            $states = ['AL', 'CT', 'DC', 'MI'];

            DB::table('user_profiles')->insert(
                [
                    'id' => UsersTableSeeder::DEFAULT_ADMIN,
                    'user_id' => UsersTableSeeder::DEFAULT_ADMIN,
                    'company_name' => $faker->company,
                    'first_name' => $faker->firstName,
                    'last_name' => $faker->lastName,
                    'business_name' => $faker->company,
                    'address' => $faker->address,
                    'address2' => $faker->address,
                    'apt' => random_int(10000, 999999999),
                    'city' => $faker->city,
                    'state' => $states[array_rand($states)],
                    'zip' => $faker->postcode,
                    'country' => 'US',
                    'cell_phone' => $faker->e164PhoneNumber,
                    'work_phone' => $faker->e164PhoneNumber,
                    'latitude' => $faker->latitude,
                    'longitude' => $faker->longitude,
                ]
            );

            DB::table('user_profiles')->insert(
                [
                    'id' => UsersTableSeeder::ADMIN2,
                    'user_id' => UsersTableSeeder::ADMIN2,
                    'company_name' => $faker->company,
                    'first_name' => $faker->firstName,
                    'last_name' => $faker->lastName,
                    'business_name' => $faker->company,
                    'address' => $faker->address,
                    'address2' => $faker->address,
                    'apt' => $faker->realText,
                    'city' => $faker->city,
                    'state' => $states[array_rand($states)],
                    'zip' => $faker->postcode,
                    'country' => 'US',
                    'cell_phone' => $faker->e164PhoneNumber,
                    'work_phone' => $faker->e164PhoneNumber,
                    'latitude' => $faker->latitude,
                    'longitude' => $faker->longitude,
                ]
            );

            DB::table('user_profiles')->insert(
                [
                    'id' => UsersTableSeeder::USER_BLOCKED,
                    'user_id' => UsersTableSeeder::USER_BLOCKED,
                    'company_name' => $faker->company,
                    'first_name' => $faker->firstName,
                    'last_name' => $faker->lastName,
                    'business_name' => $faker->company,
                    'address' => $faker->address,
                    'address2' => $faker->address,
                    'apt' => $faker->realText,
                    'city' => $faker->city,
                    'state' => $states[array_rand($states)],
                    'zip' => $faker->postcode,
                    'country' => 'US',
                    'cell_phone' => $faker->e164PhoneNumber,
                    'work_phone' => $faker->e164PhoneNumber,
                    'latitude' => $faker->latitude,
                    'longitude' => $faker->longitude,
                ]
            );

            DB::table('user_profiles')->insert(
                [
                    'id' => UsersTableSeeder::USER_MANAGER,
                    'user_id' => UsersTableSeeder::USER_MANAGER,
                    'company_name' => $faker->company,
                    'first_name' => $faker->firstName,
                    'last_name' => $faker->lastName,
                    'business_name' => $faker->company,
                    'address' => $faker->address,
                    'address2' => $faker->address,
                    'apt' => $faker->realText,
                    'city' => $faker->city,
                    'state' => $states[array_rand($states)],
                    'zip' => $faker->postcode,
                    'country' => 'US',
                    'cell_phone' => $faker->e164PhoneNumber,
                    'work_phone' => $faker->e164PhoneNumber,
                    'latitude' => $faker->latitude,
                    'longitude' => $faker->longitude,
                ]
            );

            DB::table('user_profiles')->insert(
                [
                    'id' => UsersTableSeeder::USER_WHOLESEALER,
                    'user_id' => UsersTableSeeder::USER_WHOLESEALER,
                    'company_name' => $faker->company,
                    'first_name' => $faker->firstName,
                    'last_name' => $faker->lastName,
                    'business_name' => $faker->company,
                    'wholesaler' => true,
                    'address' => $faker->address,
                    'address2' => $faker->address,
                    'apt' => $faker->realText,
                    'city' => $faker->city,
                    'state' => $states[array_rand($states)],
                    'zip' => $faker->postcode,
                    'country' => 'US',
                    'cell_phone' => $faker->e164PhoneNumber,
                    'work_phone' => $faker->e164PhoneNumber,
                    'latitude' => $faker->latitude,
                    'longitude' => $faker->longitude,
                ]
            );

            DB::table('user_profiles')->insert(
                [
                    'id' => UsersTableSeeder::USER_RECEIVER,
                    'user_id' => UsersTableSeeder::USER_RECEIVER,
                    'company_name' => $faker->company,
                    'first_name' => $faker->firstName,
                    'last_name' => $faker->lastName,
                    'business_name' => $faker->company,
                    'address' => $faker->address,
                    'address2' => $faker->address,
                    'apt' => $faker->realText,
                    'city' => $faker->city,
                    'state' => $states[array_rand($states)],
                    'zip' => $faker->postcode,
                    'country' => 'US',
                    'cell_phone' => $faker->e164PhoneNumber,
                    'work_phone' => $faker->e164PhoneNumber,
                    'latitude' => $faker->latitude,
                    'longitude' => $faker->longitude,
                ]
            );

            DB::table('user_profiles')->insert(
                [
                    'id' => UsersTableSeeder::USER_BUYER,
                    'user_id' => UsersTableSeeder::USER_BUYER,
                    'company_name' => $faker->company,
                    'first_name' => $faker->firstName,
                    'last_name' => $faker->lastName,
                    'business_name' => $faker->company,
                    'address' => $faker->address,
                    'address2' => $faker->address,
                    'apt' => $faker->realText,
                    'city' => $faker->city,
                    'state' => $states[array_rand($states)],
                    'zip' => $faker->postcode,
                    'country' => 'US',
                    'cell_phone' => $faker->e164PhoneNumber,
                    'work_phone' => $faker->e164PhoneNumber,
                    'latitude' => $faker->latitude,
                    'longitude' => $faker->longitude,
                ]
            );

            DB::table('user_profiles')->insert(
                [
                    'id' => UsersTableSeeder::USER_INACTIVE,
                    'user_id' => UsersTableSeeder::USER_INACTIVE,
                    'company_name' => $faker->company,
                    'first_name' => $faker->firstName,
                    'last_name' => $faker->lastName,
                    'business_name' => $faker->company,
                    'address' => $faker->address,
                    'address2' => $faker->address,
                    'apt' => $faker->realText,
                    'city' => $faker->city,
                    'state' => $states[array_rand($states)],
                    'zip' => $faker->postcode,
                    'country' => 'US',
                    'cell_phone' => $faker->e164PhoneNumber,
                    'work_phone' => $faker->e164PhoneNumber,
                    'latitude' => $faker->latitude,
                    'longitude' => $faker->longitude,
                ]
            );

            DB::table('user_profiles')->insert(
                [
                    'id' => UsersTableSeeder::USER_BUYER_1,
                    'user_id' => UsersTableSeeder::USER_BUYER_1,
                    'company_name' => $faker->company,
                    'first_name' => $faker->firstName,
                    'last_name' => $faker->lastName,
                    'business_name' => $faker->company,
                    'address' => $faker->address,
                    'address2' => $faker->address,
                    'apt' => $faker->realText,
                    'city' => $faker->city,
                    'state' => $states[array_rand($states)],
                    'zip' => $faker->postcode,
                    'country' => 'US',
                    'cell_phone' => $faker->e164PhoneNumber,
                    'work_phone' => $faker->e164PhoneNumber,
                    'latitude' => $faker->latitude,
                    'longitude' => $faker->longitude,
                ]
            );

            DB::table('user_profiles')->insert(
                [
                    'id' => UsersTableSeeder::USER_BUYER_2,
                    'user_id' => UsersTableSeeder::USER_BUYER_2,
                    'company_name' => $faker->company,
                    'first_name' => $faker->firstName,
                    'last_name' => $faker->lastName,
                    'business_name' => $faker->company,
                    'address' => $faker->address,
                    'address2' => $faker->address,
                    'apt' => $faker->realText,
                    'city' => $faker->city,
                    'state' => $states[array_rand($states)],
                    'zip' => $faker->postcode,
                    'country' => 'US',
                    'cell_phone' => $faker->e164PhoneNumber,
                    'work_phone' => $faker->e164PhoneNumber,
                    'latitude' => $faker->latitude,
                    'longitude' => $faker->longitude,
                ]
            );
    }
}
