<?php

namespace Tests\Feature\Api\Config;

use Illuminate\Testing\Fluent\AssertableJson;
use Tests\ApiTestCase;

class ConfigTest extends ApiTestCase
{
    /**
     * @return string
     */
    public function getMethod(): string
    {
        return self::METHOD_GET;
    }

    /**
     * Url of method that will be tested
     *
     * @return string
     */
    protected function getUrl(): string
    {
        return '/config';
    }

    /** @test */
    public function testGetStatesList()
    {
        $this->send($this->getMethod(), $this->getUrl())
            ->assertStatus(200)
            ->assertJson(fn(AssertableJson $json) => $json->whereAllType([
                'code' => 'integer',
                'status' => 'string',
                'message' => 'string',
                'result.parameters' => 'array',
                'result.parameters.warehouses' => 'array',
                'result.parameters.deliveryMethods' => 'array',
                'result.parameters.receiptTypes' => 'array',
                'result.errors' => 'array',
            ]));
    }
}
