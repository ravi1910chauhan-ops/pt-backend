<?php

namespace Tests\Feature\Api\User;

use App\Models\Auth\User;
use App\Models\Profile\UserProfile;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\ProviderDataTrait;
use Tests\ApiTestCase;

class UpdateCurrentUserTest extends ApiTestCase
{
    use ProviderDataTrait;

    /**
     * @return string
     */
    public function getMethod(): string
    {
        return self::METHOD_PUT;
    }

    /**
     * Url of method that will be tested
     *
     * @return string
     */
    protected function getUrl(): string
    {
        return '/user/current';
    }

    /** @test */
    public function testUpdateSuccess()
    {
        /** @var User $user */
        $user = User::factory()->create(['uid' => 123]);
        $this->loginUser($user);
        UserProfile::factory([
            'user_id' => $user->id,
            'social_security' => '333333333',
            'cell_phone' => '+18645453755'])
            ->create();
        foreach ($this->getProviderData('success') as $data) {
            $response = $this->send($this->getMethod(), $this->getUrl(), $data['request'])
                ->assertJson(fn(AssertableJson $json) => $json->whereAllType($data['responseType']));
            $response->assertStatus(200);

            foreach ($data['response'] as $dataResponse) {
                $response->assertJsonFragment($dataResponse);
            }
        }
    }

    /** @test */
    public function testValidation()
    {
        /** @var User $user */
        $admin = User::factory(['role_id' => User::ROLE_ADMIN, 'email_verified_at' => time()])->create();
        $user = User::factory(['role_id' => User::ROLE_BUYER, 'email_verified_at' => time()])->create();
        $this->loginUser($admin);
        UserProfile::factory(
            [
                'user_id' => $admin->id,
                'cell_phone' => '+11234567890',
                'social_security' => '111111111'
            ]
        )->create();

        UserProfile::factory(
            [
                'user_id' => $user->id,
                'cell_phone' => '+11234567891',
                'social_security' => '111111112'
            ]
        )->create();

        foreach ($this->getProviderData('validation') as $data) {
            $response = $this->send($this->getMethod(), $this->getUrl(), $data['request']);
            $response->assertStatus(422)
                ->assertJsonFragment($data['response']);
        }
    }
}
