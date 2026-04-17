<?php

namespace Tests\Feature\Api\Search;

use App\Models\Auth\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\UsersTableSeeder;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\ApiTestCase;
use Tests\PermissionTestTrait;
use Tests\ProviderDataTrait;

class GeneralSearchTest extends ApiTestCase
{
    use ProviderDataTrait, PermissionTestTrait;

    public function getMethod():string
    {
        return self::METHOD_GET;
    }

    /**
     * Url of method that will be test
     * @return string
     */
    protected function getUrl(): string
    {
        return '/search';
    }

    public function testGetListSuccess()
    {
        $this->seed(DatabaseSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::ADMIN2)->firstOrFail();
        $this->loginUser($user);

        foreach ($this->getProviderData('list') as $data) {
            $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => 'test'])->assertStatus(200);
            $response->assertJson(fn(AssertableJson $json) => $json->whereAllType($data['responseType']));
        }
    }

    public function testSearch()
    {
        $this->seed(DatabaseSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::ADMIN2)->firstOrFail();
        $this->loginUser($user);

        foreach ($this->getProviderData('checkSearch') as $data) {
            $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => $data['request']['search']]);
            $response->assertStatus(200);

            foreach ($data['response'] as $dataResponse) {
                $response->assertJsonFragment($dataResponse);
            }
        }
    }

    public function testValidation()
    {
        $this->seed(DatabaseSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::ADMIN2)->firstOrFail();
        $this->loginUser($user);

        foreach ($this->getProviderData('validation') as $data) {
            $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => $data['request']['search']]);
            $response->assertStatus(422)
                ->assertJsonFragment($data['response']);
        }
    }

    public function testPagination()
    {
        $this->seed(DatabaseSeeder::class);
        $user = User::query()->where('id', UsersTableSeeder::ADMIN2)->firstOrFail();
        $this->loginUser($user);

        for ($i = 1; $i <= 25; $i++) {
            $user = User::factory(['email' => 'test'.$i.'@nosend.net'])->create();
        }
        User::factory()->count(25)->create();

        $response = $this->send($this->getMethod(), $this->getUrl(), ['search' => 'test']);
        $response->assertStatus(200);
        $response->assertJsonFragment(
            [
                'totalCount' => 25,
                'pageCount' => 2,
                'currentPage' => 1,
                'perPage' => 20
            ]);

        $response2 = $this->send($this->getMethod(), $this->getUrl(), ['search' => 'test', 'page' => 2, 'perPage' => 15]);
        $response2->assertStatus(200);
        $response2->assertJsonFragment(
            [
                'totalCount' => 25,
                'pageCount' => 2,
                'currentPage' => 2,
                'perPage' => 15
            ]);
    }

    /** @test */
    public function testAccessForbidden()
    {
        $this->seed(UsersTableSeeder::class);
        $roles = [
            UsersTableSeeder::USER_RECEIVER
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
