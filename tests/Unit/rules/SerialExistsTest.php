<?php

namespace Tests\Unit\rules;

use App\Helpers\RandomHelper;
use App\Http\Rules\SerialExists;
use App\Models\Item\Item;
use Tests\TestCase;
use App\Models\Receipt\Receipt;
use App\Models\Auth\User;

class SerialExistsTest extends TestCase
{
    public function testRules()
    {
        $this->seed();
        $item = Item::factory()->create(['required_serial_length' => 20]);
        $serialCode = RandomHelper::generateSerial($item->required_serial_length);
        $user = User::factory([
            'uid' => 999,
            'email' => 'firstUser@nosend.net',
            'role_id' => User::ROLE_BUYER
        ])->create();
        $receipt = Receipt::factory()->create(
            [
                'id' => 987,
                "delivery_method" => Receipt::DELIVERY_SHIP_DIRECT,
                "no_tracking" => false,
                "no_buyer" => false,
                "buyer_id" =>  $user->id,
                "no_items" => false
            ]);
        $result = (new SerialExists($receipt))->passes('id', [$receipt->id]);

        $this->assertIsBool($result);
    }
    
    public function testMessage()
    {
        $this->assertIsString((new SerialExists())->message());
    }
    
    public function testGetValidationErrorKey()
    {
        $this->assertIsString((new SerialExists())->getValidationErrorKey());
    }
}
