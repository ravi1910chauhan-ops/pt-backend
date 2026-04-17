<?php

namespace Tests\Unit\services;

use App\Models\Auth\User;
use App\Models\Profile\UserProfile;
use App\Services\Auth\ChangeEmailService;
use App\Services\Auth\UpdateUserService;
use Mockery;
use Tests\TestCase;

class UpdateUserServiceTest extends TestCase
{
    public function testUpdate()
    {
        $user = User::factory()->create();
        $data = UserProfile::factory()->create(['user_id' => $user->id]);
        $preparedData = $this->prepareData($data, $user);
        $mock = Mockery::mock(ChangeEmailService::class);
        $result = (new UpdateUserService($mock))->update($user, $preparedData);
        $this->assertEquals(true, $result instanceof User);
    }

    public function testUpdateCurrent()
    {
        $user = User::factory()->create();
        $data = UserProfile::factory()->create(['user_id' => $user->id]);
        $preparedData = $this->prepareData($data, $user);
        $mock = Mockery::mock(ChangeEmailService::class);
        $result = (new UpdateUserService($mock))->update($user, $preparedData);
        $this->assertEquals(true, $result instanceof User);
    }

    /**
     * @param UserProfile $userProfile
     * @param User $user
     *
     * @return array
     */
    public function prepareData(UserProfile $userProfile, User $user): array
    {
        return [
            'firstName' => $userProfile->first_name,
            'lastName' => $userProfile->last_name,
            'businessName' => $userProfile->business_name,
            'dateOfBirth' => 135454454554,
            'socialSecurity' => 'test',
            'address' => $userProfile->address,
            'address2' => $userProfile->address2,
            'apt' => $userProfile->apt,
            'country' => $userProfile->country,
            'city' => $userProfile->city,
            'state' => $userProfile->state,
            'cellPhone' => $userProfile->cell_phone,
            'reasonForJoin' => $userProfile->reason_for_join,
            'referralSource' => $userProfile->referral_source,
            'zip' => $userProfile->zip,
            'wholesaler' => 'test',
            'notificationsReceiving' => 'test',
            'role' => $user->role_id,
            'email' => $user->email,
        ];
    }
}
