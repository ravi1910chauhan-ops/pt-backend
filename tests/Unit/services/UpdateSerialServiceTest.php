<?php

namespace Tests\Unit\services;

use App\Models\Item\Item;
use App\Models\Serial\Serial;
use App\Models\Serial\SerialHistory;
use App\Services\Serial\UpdateSerialService;
use Database\Seeders\ItemTableSeeder;
use Database\Seeders\UsersTableSeeder;
use Tests\TestCase;
use Throwable;

class UpdateSerialServiceTest extends TestCase
{
    /**
     * @throws Throwable
     */
    public function testUpdate()
    {
        $this->seed();
        /** @var Serial $serial */
        $serial = Serial::factory()->create(
            [
                'item_id' => ItemTableSeeder::ITEM_1,
                'serial' => 'test',
            ]
        );

        $serialHistory = SerialHistory::factory()->create(
            [
                'serial_id' => $serial->id
            ]
        );

        $newSerialData = $this->prepareData($serial);

        $result = (new UpdateSerialService())->update($serial, $newSerialData);

        $this->assertEquals(true, $result instanceof Serial);
    }

    public function prepareData(Serial $oldSerialData): array
    {
        $item = Item::where('id', ItemTableSeeder::ITEM_1)->first();
        return [
            'serialCode' => $oldSerialData['serial'],
            'sku' => $item->sku,
        ];
    }
}
