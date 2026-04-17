<?php

namespace Database\Factories\Receipt;

use App\Models\Item\Item;
use App\Models\Receipt\Receipt;
use App\Models\Receipt\ReceiptItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Class ReceiptItemFactory
 * @package Database\Factories\Receipt
 */
class ReceiptItemFactory extends Factory
{
    /**
     * @var string
     */
    protected $model = ReceiptItem::class;

    /**
     * @return array
     */
    public function definition(): array
    {
        return [
            'receipt_id' => Receipt::factory(),
            'item_id' => Item::factory(),
            'expected_qty' => mt_rand(1, 100),
            'cost' => mt_rand(1, 100),
            'commission' => mt_rand(1, 100),
            'received_qty' => 0,
            'total_cost' => 0,
        ];
    }
}
