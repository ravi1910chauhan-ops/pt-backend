<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Http\Requests\Api\Warehouse\WarehouseCreate;
use Database\Seeders\WarehouseTableSeeder;
use App\Models\Warehouse\Warehouse;
use App\Http\Resources\Api\Warehouse\WarehouseResource;

class WarehouseResourceTest extends TestCase
{

    public function testToArray()
    {
        $data = [
            'warehouse_id' => 'warehouse_id',
            'wholesale' => false,
            'address' => false,
            'apt' => null,
            'city' => 'Test',
            'state' => 'AL',
            'country' => 'US',
            'zip' => 12345,
        ];
        $request = new WarehouseCreate();
        $request->merge($data);
        $model = Warehouse::query()->create($data);

        $resource = (new WarehouseResource($model))->toArray($request);
        $this->assertArrayHasKey('id', $resource);
        $this->assertArrayHasKey('updatedAt', $resource);
    }
}
