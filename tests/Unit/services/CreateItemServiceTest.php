<?php

namespace Tests\Unit;

use App\Http\Requests\Api\Item\ItemCreate;
use App\Services\Image\CreateImageService;
use App\Services\Image\ImageRelationService;
use App\Services\Image\ImageService;
use App\Services\Item\CheckUpcService;
use App\Services\Item\CreateItemService;
use GuzzleHttp\Client;
use Mockery;
use Tests\TestCase;
use Illuminate\Support\Facades\Validator;

class CreateItemServiceTest extends TestCase
{
    private const VALID_UPC = '1901987646';

    public function testCreate()
    {
        $data = [
            'upc' => self::VALID_UPC,
            'title' => 'Test title',
            'sku' => 'Test-sku',
            'cost' => 25.55,
            'sync' => true,
        ];
        $request = new ItemCreate();
        $validator = Validator::make($data, $request->rules());

        $this->assertFalse($validator->passes());

        $client = Mockery::mock(Client::class);
        $checkUpcService = new CheckUpcService($client);
        $imageRelationService = new ImageRelationService();
        $createImageService = new CreateImageService(new ImageService());
        $model = (new CreateItemService($checkUpcService, $imageRelationService, $createImageService))->create($data);
        $this->assertNotNull($model);
    }
}
