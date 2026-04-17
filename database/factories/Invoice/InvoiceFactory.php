<?php

namespace Database\Factories\Invoice;

use App\Models\Auth\User;
use App\Models\Invoice\Invoice;
use App\Models\Warehouse\Warehouse;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Class InvoiceFactory
 * @package Database\Factories\Invoice
 */
class InvoiceFactory extends Factory
{
    /**
     * @var string
     */
    protected $model = Invoice::class;

    /**
     * @return array
     */
    public function definition(): array
    {
        return [
            'warehouse_id' => Warehouse::factory(),
            'buyer_id' => function () {
                return User::factory()->create(['role_id' => User::ROLE_BUYER])->id;
            },
            'status' => mt_rand(Invoice::STATUS_SALES_ORDER, Invoice::STATUS_COMPLETE),
            'created_by' => function () {
                return User::factory()->create(['role_id' => User::ROLE_ADMIN])->id;
            },
            'due_date' => time(),
            'notes' => 'Lorem ipsum',
        ];
    }
}
