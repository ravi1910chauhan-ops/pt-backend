<?php

namespace Tests\Feature\Api\User;

use Tests\ApiTestCase;
use Tests\ProviderDataTrait;

class EmailCheckTest extends ApiTestCase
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
        return '/email/check';
    }

    /** @test */
    public function testEmailCheckSuccess()
    {
        foreach ($this->getProviderData('emailCheckSuccess') as $data) {
            $response = $this->send($this->getMethod(), $this->getUrl(), $data['request']);
            $response->assertStatus(200);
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
}
