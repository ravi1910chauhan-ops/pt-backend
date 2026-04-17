<?php

namespace Tests\Feature\Api\User;

use Tests\ProviderDataTrait;
use Tests\ApiTestCase;
use App\Models\Auth\User;

class SendVerificationCodeTest extends ApiTestCase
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
        return '/user/send-code';
    }

    /** @test */
    public function testSendCodeSuccess()
    {
        $this->markTestSkipped();
        foreach ($this->getProviderData('success') as $data) {
            $response = $this->send($this->getMethod(), $this->getUrl(), $data['request']);
            $response->assertStatus(204);
        }
    }

    /** @test */
    public function testValidation()
    {
        foreach ($this->getProviderData('validation') as $data) {
            $response = $this->send($this->getMethod(), $this->getUrl(), $data['request']);
            $response->assertStatus(422)
                ->assertJsonFragment($data['response']);
        }
    }

    /** @test */
    public function testValidation3triesPhone()
    {
        foreach ($this->getProviderData('validationPhone3Times') as $data) {
            $this->send($this->getMethod(), $this->getUrl(), $data['request']);
            $this->send($this->getMethod(), $this->getUrl(), $data['request']);
            $this->send($this->getMethod(), $this->getUrl(), $data['request']);

            $response = $this->send($this->getMethod(), $this->getUrl(), $data['request']);
            $response->assertStatus(429)
                ->assertJsonFragment($data['response']);
        }
    }
}
