<?php

namespace Database\Seeders;

use App\Models\Auth\User;
use Illuminate\Database\Seeder;

class UsersTableSeeder extends Seeder
{

    public const DEFAULT_ADMIN = 1;
    public const USER_BLOCKED = 2;
    public const USER_MANAGER = 3;
    public const USER_WHOLESEALER = 4;
    public const USER_RECEIVER = 5;
    public const USER_BUYER = 6;
    public const ADMIN2 = 7;
    public const USER_INACTIVE = 8;
    public const USER_BUYER_1 = 9;
    public const USER_BUYER_2 = 10;

    public const DEFAULT_PASSWORD = 'Password_0';

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
            User::create(
                [
                    'id' => self::DEFAULT_ADMIN,
                    'uid' => self::DEFAULT_ADMIN,
                    'name' => 'admin',
                    'email' => 'admin@nosend.net',
                    'role_id' => User::ROLE_ADMIN,
                    'email_verified_at' => now(),
                    'phone_verified_at' => now(),
                    'password' => bcrypt(self::DEFAULT_PASSWORD),
                    'status' => User::STATUS_ACTIVE,
                    'created_by' => User::CREATED_BY_ADMIN,
                    'created_at' => time(),
                    'updated_at' => time(),
                ]
            );

            User::create(
                [
                    'id' => self::USER_BLOCKED,
                    'uid' => self::USER_BLOCKED,
                    'name' => 'blocked',
                    'email' => 'blocked@nosend.net',
                    'role_id' => User::ROLE_BUYER,
                    'email_verified_at' => now(),
                    'password' => bcrypt(self::DEFAULT_PASSWORD),
                    'status' => User::STATUS_BLOCKED,
                    'created_by' => User::CREATED_BY_ADMIN,
                    'created_at' => time(),
                    'updated_at' => time(),
                ]
            );

            User::create(
                [
                    'id' => self::USER_MANAGER,
                    'uid' => self::USER_MANAGER,
                    'name' => 'manager',
                    'email' => 'manager@nosend.net',
                    'role_id' => User::ROLE_MANAGER,
                    'email_verified_at' => now(),
                    'phone_verified_at' => now(),
                    'password' => bcrypt(self::DEFAULT_PASSWORD),
                    'status' => User::STATUS_ACTIVE,
                    'created_by' => User::CREATED_BY_USER,
                    'created_at' => time(),
                    'updated_at' => time(),
                ]
            );

            User::create(
                [
                    'id' => self::USER_WHOLESEALER,
                    'uid' => self::USER_WHOLESEALER,
                    'name' => 'wholesaler',
                    'email' => 'wholesaler@nosend.net',
                    'role_id' => User::ROLE_BUYER,
                    'email_verified_at' => now(),
                    'phone_verified_at' => now(),
                    'password' => bcrypt(self::DEFAULT_PASSWORD),
                    'status' => User::STATUS_ACTIVE,
                    'created_by' => User::CREATED_BY_USER,
                    'created_at' => time(),
                    'updated_at' => time(),
                ]
            );

            User::create(
                [
                    'id' => self::USER_RECEIVER,
                    'uid' => self::USER_RECEIVER,
                    'name' => 'receiver',
                    'email' => 'receiver@nosend.net',
                    'role_id' => User::ROLE_RECEIVER,
                    'email_verified_at' => now(),
                    'phone_verified_at' => now(),
                    'password' => bcrypt(self::DEFAULT_PASSWORD),
                    'status' => User::STATUS_ACTIVE,
                    'created_by' => User::CREATED_BY_ADMIN,
                    'created_at' => time(),
                    'updated_at' => time(),
                ]
            );

            User::create(
                [
                    'id' => self::USER_BUYER,
                    'uid' => self::USER_BUYER,
                    'name' => 'buyer',
                    'email' => 'buyer@nosend.net',
                    'role_id' => User::ROLE_BUYER,
                    'email_verified_at' => now(),
                    'phone_verified_at' => now(),
                    'password' => bcrypt(self::DEFAULT_PASSWORD),
                    'status' => User::STATUS_ACTIVE,
                    'created_by' => User::CREATED_BY_USER,
                    'balance' => 100,
                    'created_at' => time(),
                    'updated_at' => time(),
                ]
            );

            User::create(
                [
                    'id' => self::ADMIN2,
                    'uid' => self::ADMIN2,
                    'name' => 'admin2',
                    'email' => 'admin2@nosend.net',
                    'role_id' => User::ROLE_ADMIN,
                    'email_verified_at' => now(),
                    'phone_verified_at' => now(),
                    'password' => bcrypt(self::DEFAULT_PASSWORD),
                    'status' => User::STATUS_ACTIVE,
                    'created_by' => User::CREATED_BY_ADMIN,
                    'created_at' => time(),
                    'updated_at' => time(),
                ]
            );

            User::create(
                [
                    'id' => self::USER_INACTIVE,
                    'uid' => self::USER_INACTIVE,
                    'name' => 'inactive',
                    'email' => 'inactive@nosend.net',
                    'role_id' => User::ROLE_BUYER,
                    'password' => bcrypt(self::DEFAULT_PASSWORD),
                    'status' => User::STATUS_NEW,
                    'created_by' => User::CREATED_BY_USER,
                    'created_at' => time(),
                    'updated_at' => time(),
                ]
            );

            User::create(
                [
                    'id' => self::USER_BUYER_1,
                    'uid' => self::USER_BUYER_1,
                    'name' => 'buyer1',
                    'email' => 'buyer1@nosend.net',
                    'role_id' => User::ROLE_BUYER,
                    'email_verified_at' => now(),
                    'phone_verified_at' => now(),
                    'password' => bcrypt(self::DEFAULT_PASSWORD),
                    'status' => User::STATUS_ACTIVE,
                    'created_by' => User::CREATED_BY_USER,
                    'balance' => 100,
                    'created_at' => time(),
                    'updated_at' => time(),
                ]
            );

            User::create(
                [
                    'id' => self::USER_BUYER_2,
                    'uid' => self::USER_BUYER_2,
                    'name' => 'buyer2',
                    'email' => 'buyer2@nosend.net',
                    'role_id' => User::ROLE_BUYER,
                    'email_verified_at' => now(),
                    'phone_verified_at' => now(),
                    'password' => bcrypt(self::DEFAULT_PASSWORD),
                    'status' => User::STATUS_ACTIVE,
                    'created_by' => User::CREATED_BY_USER,
                    'balance' => 100,
                    'created_at' => time(),
                    'updated_at' => time(),
                ]
            );
    }
}
