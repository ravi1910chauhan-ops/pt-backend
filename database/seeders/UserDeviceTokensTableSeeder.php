<?php

namespace Database\Seeders;

use App\Models\Auth\UserDeviceToken;
use Illuminate\Database\Seeder;

class UserDeviceTokensTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
            $expireTime = 30*24*3600;

            UserDeviceToken::create([
                'user_id' => UsersTableSeeder::DEFAULT_ADMIN,
                'device_info' => 'Linux-unknown-unknown',
                'expires_at' => $expireTime + time(),
                'created_at' => time(),
                'updated_at' => time(),
            ]);
            UserDeviceToken::create([
                'user_id' => UsersTableSeeder::DEFAULT_ADMIN,
                'device_info' => 'unknown-unknown-unknown',
                'expires_at' => $expireTime + time(),
                'created_at' => time(),
                'updated_at' => time(),
            ]);
            UserDeviceToken::create([
                'user_id' => UsersTableSeeder::USER_BUYER,
                'device_info' => 'Linux-unknown-unknown',
                'expires_at' => $expireTime + time(),
                'created_at' => time(),
                'updated_at' => time(),
            ]);
            UserDeviceToken::create([
                'user_id' => UsersTableSeeder::USER_BUYER,
                'device_info' => 'unknown-unknown-unknown',
                'expires_at' => $expireTime + time(),
                'created_at' => time(),
                'updated_at' => time(),
            ]);
            UserDeviceToken::create([
                'user_id' => UsersTableSeeder::ADMIN2,
                'device_info' => 'Linux-unknown-unknown',
                'expires_at' => $expireTime + time(),
                'created_at' => time(),
                'updated_at' => time(),
            ]);
            UserDeviceToken::create([
                'user_id' => UsersTableSeeder::ADMIN2,
                'device_info' => 'unknown-unknown-unknown',
                'expires_at' => $expireTime + time(),
                'created_at' => time(),
                'updated_at' => time(),
            ]);
            UserDeviceToken::create([
                'user_id' => UsersTableSeeder::USER_RECEIVER,
                'device_info' => 'Linux-unknown-unknown',
                'expires_at' => $expireTime + time(),
                'created_at' => time(),
                'updated_at' => time(),
            ]);
            UserDeviceToken::create([
                'user_id' => UsersTableSeeder::USER_RECEIVER,
                'device_info' => 'unknown-unknown-unknown',
                'expires_at' => $expireTime + time(),
                'created_at' => time(),
                'updated_at' => time(),
            ]);
            UserDeviceToken::create([
                'user_id' => UsersTableSeeder::USER_WHOLESEALER,
                'device_info' => 'Linux-unknown-unknown',
                'expires_at' => $expireTime + time(),
                'created_at' => time(),
                'updated_at' => time(),
            ]);
            UserDeviceToken::create([
                'user_id' => UsersTableSeeder::USER_WHOLESEALER,
                'device_info' => 'unknown-unknown-unknown',
                'expires_at' => $expireTime + time(),
                'created_at' => time(),
                'updated_at' => time(),
            ]);
            UserDeviceToken::create([
                'user_id' => UsersTableSeeder::USER_BUYER,
                'device_info' => 'Windows-10.0-unknown',
                'expires_at' => $expireTime + time(),
                'created_at' => time(),
                'updated_at' => time(),
            ]);
            UserDeviceToken::create([
                'user_id' => UsersTableSeeder::DEFAULT_ADMIN,
                'device_info' => 'Windows-10.0-unknown',
                'expires_at' => $expireTime + time(),
                'created_at' => time(),
                'updated_at' => time(),
            ]);
            UserDeviceToken::create([
                'user_id' => UsersTableSeeder::ADMIN2,
                'device_info' => 'Windows-10.0-unknown',
                'expires_at' => $expireTime + time(),
                'created_at' => time(),
                'updated_at' => time(),
            ]);
            UserDeviceToken::create([
                'user_id' => UsersTableSeeder::USER_RECEIVER,
                'device_info' => 'Windows-10.0-unknown',
                'expires_at' => $expireTime + time(),
                'created_at' => time(),
                'updated_at' => time(),
            ]);
    }
}
