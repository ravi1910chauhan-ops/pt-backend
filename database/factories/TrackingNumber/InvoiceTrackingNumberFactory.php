<?php

namespace Database\Factories\TrackingNumber;

use App\Helpers\RandomHelper;
use App\Models\Auth\User;
use App\Models\Invoice\Invoice;
use App\Models\TrackingNumber\InvoiceTrackingNumber;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Class InvoiceTrackingNumberFactory
 * @package Database\Factories\TrackingNumber
 */
class InvoiceTrackingNumberFactory extends Factory
{
    /**
     * @var string
     */
    protected $model = InvoiceTrackingNumber::class;

    public function definition(): array
    {
        return [
            'invoice_id'=> Invoice::factory(),
            'tracking_number' => RandomHelper::generateTracking(35),
            'created_by' => function () {
                return User::factory()->create(['role_id' => User::ROLE_MANAGER])->id;
            },
        ];
    }
}
