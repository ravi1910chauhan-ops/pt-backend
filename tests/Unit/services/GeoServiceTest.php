<?php

namespace Tests\Unit\services;

use App\Services\Geo\GeoService;
use Tests\TestCase;

class GeoServiceTest extends TestCase
{
    public function testGetStatesList()
    {
        $result = (new GeoService())->getStatesList();

        $this->assertIsArray($result);
    }

    public function testGetCountriesList()
    {
        $result = (new GeoService())->getCountriesList();

        $this->assertIsArray($result);
    }
}
