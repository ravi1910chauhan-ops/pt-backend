<?php

namespace Tests\Unit;

use App\Http\Requests\Api\User\CreateUser;
use App\Http\Resources\Api\User\UserProfileResource;
use App\Models\Auth\User;
use App\Services\Auth\CreateUserService;
use Tests\TestCase;

class UserProfileResourceTest extends TestCase
{

    public function testToArray()
    {
        $data = [
            'role' => User::ROLE_BUYER,
            'wholesaler' => false,
            'email' => 'john.doe@nosend.net',
            'firstName' => 'John',
            'lastName' => 'Doe',
            'businessName' => 'Business',
            'address' => '123 Maple Street Anytown, PA 17101',
            'apt' => '32',
            'city' => 'New-York',
            'state' => 'NY',
            'country' => 'US',
            'zip' => 12345,
            'notificationsReceiving' => true,
        ];
        $request = new CreateUser();
        $request->merge($data);
        $model = (new CreateUserService())->createUser($data);

        $resource = (new UserProfileResource($model))->toArray($request);
        $this->assertArrayHasKey('userId', $resource);
        $this->assertArrayHasKey('updatedAt', $resource);
    }
}
