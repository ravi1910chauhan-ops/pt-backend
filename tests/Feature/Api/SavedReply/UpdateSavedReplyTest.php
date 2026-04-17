<?php

namespace Tests\Feature\Api\SavedReply;

use App\Models\SavedReply\SavedReply;
use Database\Seeders\UsersTableSeeder;
use Tests\ApiTestCase;
use App\Models\Auth\User;
use Tests\PermissionTestTrait;
use Tests\ProviderDataTrait;
use Illuminate\Testing\Fluent\AssertableJson;

class UpdateSavedReplyTest extends ApiTestCase
{
    use ProviderDataTrait, PermissionTestTrait;

    private int $replyId = 0;

    public function getMethod():string
    {
        return self::METHOD_PUT;
    }

    /**
     * Url of method that will be test
     * @return string
     */
    protected function getUrl(): string
    {
        return '/saved-reply/' . $this->replyId;
    }

    private function initUser()
    {
        $this->seed(UsersTableSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::ADMIN2)->firstOrFail();
        $this->loginUser($user);
    }

    private function sendRequest(array $request)
    {
        return $this->send($this->getMethod(), $this->getUrl(), $request);
    }

    /** @test */
    public function testUpdateSuccess()
    {
        $this->initUser();
        /** @var SavedReply $savedReply */
        $savedReply = SavedReply::factory()->create();
        $this->replyId = $savedReply->id;
        foreach ($this->getProviderData('success') as $data) {
            $response = $this->sendRequest($data['request'])->assertStatus(200);
            $response->assertJson(fn(AssertableJson $json) => $json->whereAllType($data['responseType']));
        }
    }

    /** @test */
    public function testValidation()
    {
        $this->initUser();
        $savedReply = SavedReply::factory()->create();
        $this->replyId = $savedReply->id;
        foreach ($this->getProviderData('validation') as $data) {
            $response = $this->send($this->getMethod(), $this->getUrl(), $data['request']);
            $response->assertStatus(422);
            $response->assertJsonFragment($data['response']);
        }
    }

    /** @test */
    public function testAccessForbidden()
    {
        $this->seed(UsersTableSeeder::class);
        $roles = [
            UsersTableSeeder::USER_RECEIVER,
            UsersTableSeeder::USER_BUYER
        ];

        $this->roles($roles);
    }

    /** @test */
    public function testUnauthorized()
    {
        $response = $this->send($this->getMethod(), $this->getUrl());
        $response->assertStatus(401);
    }
}
