<?php

namespace Tests\Feature\Api\User;

use Tests\ProviderDataTrait;
use Tests\ApiTestCase;

class RegisterBuyerTest extends ApiTestCase
{
    use ProviderDataTrait;

    /**
     * @return string
     */
    public function getMethod(): string
    {
        return self::METHOD_POST;
    }

    /**
     * Url of method that will be tested
     *
     * @return string
     */
    protected function getUrl(): string
    {
        return '/user/register';
    }

    /** @test */
    public function testRegistrationSuccess()
    {
        foreach ($this->getProviderData('success') as $data) {
            $response = $this->send($this->getMethod(), $this->getUrl(), $data['request']);
            $response->assertStatus(204);
        }
    }

    /** @test */
    public function testValidation()
    {
        $this->loginUser();
        foreach ($this->getProviderData('validation') as $data) {
            $response = $this->send($this->getMethod(), $this->getUrl(), $data['request']);
            $response->assertStatus(422)
                ->assertJsonFragment($data['response']);
        }
    }
}
