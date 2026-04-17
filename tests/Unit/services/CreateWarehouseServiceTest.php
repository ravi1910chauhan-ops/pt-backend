<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Http\Requests\Api\Warehouse\WarehouseCreate;
use Illuminate\Support\Facades\Validator;
use Database\Seeders\WarehouseTableSeeder;
use App\Models\Warehouse\Warehouse;

class CreateWarehouseServiceTest extends TestCase
{
    
    public function testCreate()
    {
        $this->seed();
        $id = count(WarehouseTableSeeder::WAREHOUSE_ITEMS) + 1;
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
        $validator = Validator::make($data, $request->rules());

        $this->assertFalse($validator->passes());
        
        $model = Warehouse::query()->create($data);
        $this->assertNotNull($model);
        $this->assertEquals($id, $model->id);
    }
}
