<?php

namespace Tests\Unit\services;

use App\Models\Serial\Serial;
use App\Models\Serial\SerialHistory;
use App\Services\Serial\DeleteSerialService;
use Database\Seeders\ItemTableSeeder;
use Database\Seeders\UsersTableSeeder;
use Tests\TestCase;
use Throwable;

class DeleteSerialServiceTest extends TestCase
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
                'serial' => 'test'
            ]
        );

        SerialHistory::factory()->create(
            [
                'serial_id' => $serial->id
            ]
        );

        $result = (new DeleteSerialService())->delete($serial);

        $this->assertTrue($result);
    }
}
