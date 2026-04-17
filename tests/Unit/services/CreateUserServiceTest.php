<?php

namespace Tests\Unit\services;

use App\Models\Auth\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Tests\TestCase;
use App\Http\Requests\Api\User\CreateUser;
use Illuminate\Support\Facades\Validator;
use Database\Seeders\UsersTableSeeder;
use App\Models\Profile\UserProfile;
use App\Services\Auth\CreateUserService;

class CreateUserServiceTest extends TestCase
{
    public function testCreateUser()
    {
        $this->seed();
        $id = UsersTableSeeder::USER_BUYER_2 + 1;
        $data = [
            'email' => 'admin1000@nosend.net',
            'password' => Hash::make(Str::random()),
            'role_id' => User::ROLE_ADMIN,
            'uid' => 1000,
        ];
        $request = new CreateUser();
        $validator = Validator::make($data, $request->rules());

        $this->assertFalse($validator->passes());
        $user = User::query()->create($data);
        $this->assertNotNull($user);
        $this->assertEquals($id, $user->id);
        $data = [
            'user_id' => $id,
            'first_name' => 'firstName',
            'last_name' => 'lastName',
            'business_name' => 'businessName',
            'address' => 'address',
            'apt' => 'apt',
            'country' => 'US',
            'city' => 'Test',
            'state' => 'AL',
            'zip' => 12345,
            'wholesaler' => false,
            'notifications_receiving' => true,
        ];
        $validator = Validator::make($data, $request->rules());

        $this->assertFalse($validator->passes());
        $userProfile = UserProfile::query()->create($data);
        $this->assertNotNull($userProfile);
    }

    public function testGenerateUniqId()
    {
        $data = [
            'email' => 'admin100@nosend.net',
            'password' => Hash::make(Str::random()),
            'role_id' => User::ROLE_ADMIN,
            'uid' => 10001,
        ];
        $request = new CreateUser();
        $validator = Validator::make($data, $request->rules());
        $this->assertFalse($validator->passes());
        $user = User::query()->create($data);
        $data = [
            'email' => 'admin1000@nosend.net',
            'password' => Hash::make(Str::random()),
            'role_id' => User::ROLE_ADMIN,
            'uid' => 11000,
        ];
        $user = User::query()->create($data);

        $number = (new CreateUserService())->generateUniqId();
        $this->assertTrue($number > 0 && $number < CreateUserService::MAX_NUMBER);
    }

    public function testUidExists()
    {
        $this->seed();
        $this->assertNotNull((new CreateUserService())->uidExists(UsersTableSeeder::DEFAULT_ADMIN));
    }
}
