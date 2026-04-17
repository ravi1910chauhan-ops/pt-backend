<?php

namespace Tests\Unit\resources;

use App\Http\Resources\Api\Csv\CsvResource;
use App\Models\Csv\Csv;
use Illuminate\Http\Request;
use Mockery;
use Tests\TestCase;

class CsvResourceTest extends TestCase
{
    public function testToArray()
    {
        $csv = new Csv();
        $csv->url = 'test';
        $request = Mockery::mock(Request::class);
        $result = (new CsvResource($csv))->toArray($request);

        $this->assertIsArray($result);
    }
}
