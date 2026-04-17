<?php

/**
 * Copyright © 2020 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Services\Item;

use App\Exceptions\GeneralException;
use App\Services\Image\CreateImageService;
use App\Services\Image\ImageRelationService;
use App\Services\Image\ImageService;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Mockery;
use Tests\TestCase;

/**
 * Class UpdateItemService
 * @package App\Services\Item
 */
class UpdateItemServiceTest extends TestCase
{
    public const VALID_UPC = '190198764690';

    /**
     * @throws GuzzleException
     * @throws GeneralException
     */
    public function testUpdate()
    {
        $data = [
            'upc' => self::VALID_UPC,
            'title' => 'Test title',
            'sku' => 'Test-sku',
            'cost' => 25.55,
            'sync' => true,
        ];
        $client = Mockery::mock(Client::class);
        $checkUpcService = new CheckUpcService($client);
        $imageRelationService = new ImageRelationService();
        $createImageService = new CreateImageService(new ImageService());
        $model = (new CreateItemService($checkUpcService, $imageRelationService, $createImageService))->create($data);

        $service = new UpdateItemService($imageRelationService, $checkUpcService);
        $data = [
            "sku" => "test 123456",
            "title" => "test 123456",
            "cost" => 0,
            "doubleVerify" => true,
            "serialRequired" => true,
            "upc" => self::VALID_UPC,
            "model" => "string",
            "partNumber" => "string",
            "brand" => "string",
            "asin" => "string",
            "requiredSerialLength" => 10,
            "description" => "string",
            "color" => "string",
            "dimension" => "10.5-50.2-45.4",
            "weight" => 50,
            "price" => 0,
            "commission" => 0,
            "boxQuantity" => 2,
            "boxWeight" => 10,
            "sync" => true,
        ];
        $result = $service->update($model, $data);

        $this->assertNotNull($result);
    }
}
