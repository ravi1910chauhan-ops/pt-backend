<?php

namespace Tests\Unit\services;

use App\Models\Auth\User;
use App\Models\Item\Item;
use App\Models\Serial\SerialHistory;
use App\Services\Serial\CreateSerialService;
use Database\Seeders\ItemTableSeeder;
use Database\Seeders\UsersTableSeeder;
use Tests\TestCase;
use Throwable;

class CreateSerialServiceTest extends TestCase
{
    /**
     * @throws Throwable
     */
    public function testCreate()
    {
        $this->seed();
        $serialData = $this->prepareData();
        $user = User::where('id', UsersTableSeeder::DEFAULT_ADMIN)->first();
        $result = (new CreateSerialService())->create($serialData, $user);

        $this->assertEquals(true, $result instanceof SerialHistory);
    }

    /**
     * @return array
     */
    public function prepareData(): array
    {
        $item = Item::where('id', ItemTableSeeder::ITEM_1)->first();
        return [
            'serialCode' => 'test',
            'sku' => $item->sku,
        ];
    }
}
