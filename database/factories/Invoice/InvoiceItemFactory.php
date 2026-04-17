<?php

namespace Database\Factories\Invoice;

use App\Models\Invoice\Invoice;
use App\Models\Invoice\InvoiceItem;
use App\Models\Item\Item;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Class InvoiceItemFactory
 * @package Database\Factories\Invoice
 */
class InvoiceItemFactory extends Factory
{
    /**
     * @var string
     */
    protected $model = InvoiceItem::class;

    /**
     * @return array
     */
    public function definition(): array
    {
        return [
            'invoice_id' => Invoice::factory(),
            'item_id' => Item::factory(),
            'quantity' => mt_rand(1, 100),
            'price' => mt_rand(1, 100),
        ];
    }
}
