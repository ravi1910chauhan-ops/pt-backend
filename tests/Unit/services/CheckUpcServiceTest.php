<?php

namespace Tests\Unit;

use App\Services\Item\CheckUpcService;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use GuzzleHttp\Psr7\Response;
use Illuminate\Support\Facades\File;
use Mockery;
use Tests\TestCase;

class CheckUpcServiceTest extends TestCase
{
    private const VALID_UPC = '190198764690';

    /**
     * @throws GuzzleException
     */
    public function testCheckUpc()
    {
        $mock = Mockery::mock(Client::class);

        $mock->shouldReceive('request')->andReturn(new Response(200,[], File::get(base_path('tests/Mock/upcCheckMock.json'))));
        $this->app->instance(Client::class, $mock);

        $response = (new CheckUpcService($mock))->lookup(self::VALID_UPC);
        $this->assertIsArray($response);
    }
}
