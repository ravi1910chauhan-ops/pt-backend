<?php

namespace Tests\Feature\Api\Geo;

use Illuminate\Testing\Fluent\AssertableJson;
use Tests\ApiTestCase;

class GeoCountriesTest extends ApiTestCase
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
        return '/geo/countries';
    }

    /** @test */
    public function testGetCountriesList()
    {

        $this->send($this->getMethod(), $this->getUrl())
            ->assertStatus(200)
            ->assertJson(fn(AssertableJson $json) => $json->whereAllType([
                'code' => 'integer',
                'status' => 'string',
                'message' => 'string',
                'result.0.id' => 'string',
                'result.0.value' => 'string']));
    }
}
