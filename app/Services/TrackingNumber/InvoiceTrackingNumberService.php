<?php
/**
 * Copyright © 2020 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Services\TrackingNumber;

use App\Models\Auth\User;
use App\Models\Courier\Courier;
use App\Models\TrackingNumber\InvoiceTrackingNumber;
use App\Services\TrackingMore\TrackingMore;
use Illuminate\Database\Eloquent\Model;

/**
 * Class InvoiceTrackingNumberService
 * @package App\Services\TrackingNumber
 */
class InvoiceTrackingNumberService
{
    /**
     * @param InvoiceTrackingNumber $invoiceTrackingNumber
     * @return bool
     */
    public function delete(InvoiceTrackingNumber $invoiceTrackingNumber): bool
    {
        return $invoiceTrackingNumber->delete();
    }

    /**
     * @param string $trackingNumber
     * @param User $user
     * @param TrackingMore $trackingMore
     * @return InvoiceTrackingNumber|null
     */
    public function create(string $trackingNumber, User $user, TrackingMore $trackingMore): ?InvoiceTrackingNumber
    {
        $invoiceTracking = null;
        $trackingMore->trackingNumbersData = $trackingMore->getTrackingNumbersData([$trackingNumber]);
        if (!empty($trackingMore->trackingNumbersData) && isset($trackingMore->trackingNumbersData[0]['data'])) {
            /** @var InvoiceTrackingNumber $invoiceTracking */
            $invoiceTracking = $this->createModel($trackingNumber, $user, $trackingMore);
            if ($invoiceTracking) {
                $trackingMore->checkNumber($invoiceTracking);
            }
        }
        return $invoiceTracking;
    }

    /**
     * @param string $trackingNumber
     * @param array $couriers
     * @param User $user
     * @return Model|null
     */
    private function createModel(string $trackingNumber, User $user, TrackingMore $trackingMore): ?Model
    {
        $couriers = $trackingMore->getCourier($trackingNumber);
        return InvoiceTrackingNumber::query()->create(
            [
                'tracking_number' => $trackingNumber,
                'created_by' => $user->id,
                'courier_id' => $couriers ? $couriers[0] : null,
                'potential_couriers' => $couriers ?? null,
            ]
        );
    }
}
