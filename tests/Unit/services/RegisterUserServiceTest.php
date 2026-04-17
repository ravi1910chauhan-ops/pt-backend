<?php

namespace Tests\Unit;

use App\Models\Auth\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Tests\TestCase;
use App\Http\Requests\Api\User\RegisterUser;
use Illuminate\Support\Facades\Validator;
use Database\Seeders\UsersTableSeeder;
use App\Models\Profile\UserProfile;

class RegisterUserServiceTest extends TestCase
{
    
    public function testRegisterUser()
    {
        $this->seed();
        $id = UsersTableSeeder::USER_BUYER_2 + 1;
        $data = [
            'email' => 'buyer2000@nosend.net',
            'password' => Hash::make(Str::random()),
            'role_id' => User::ROLE_BUYER,
            'uid' => 2000,
        ];
        $request = new RegisterUser();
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
            'cell_phone' => '+12335678901',
            'work_phone' => '+12335678902',
            'referral_source' => 'Test',
            'reason_for_join' => 1,
        ];
        
        $validator = Validator::make($data, $request->rules());

        $this->assertFalse($validator->passes());
        
        $userProfile = UserProfile::query()->create($data);
        $this->assertNotNull($userProfile);
    }
}
