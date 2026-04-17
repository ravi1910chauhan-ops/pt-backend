<?php
/**
 * Copyright © 2020 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Services\RmaTracking;

use App\Models\Auth\User;
use App\Models\RmaTracking\RmaTrackingNumber;
use Exception;
use Illuminate\Support\Facades\DB;

/**
 * Class RmaTrackingService
 * @package App\Services\RmaTracking
 */
class RmaTrackingService
{
    /**
     * @param array $data
     * @param User $user
     * @return RmaTrackingNumber|null
     */
    public function create(array $data, User $user): ?RmaTrackingNumber
    {
        DB::beginTransaction();
        try {
            /** @var RmaTrackingNumber $trackingNumber */
            $trackingNumber = RmaTrackingNumber::query()->updateOrCreate(
                [
                    'tracking_number' => $data['trackingNumber'],
                    'created_by' => $user->id,
                ]
            );
        } catch (Exception $exception) {
            DB::rollBack();
            return null;
        }

        DB::commit();
        return $trackingNumber;
    }

    public function change(RmaTrackingNumber $rmaTrackingNumber, array $data): RmaTrackingNumber
    {
        $rmaTrackingNumber->notes = $data['notes'];
        $rmaTrackingNumber->update();

        return $rmaTrackingNumber;
    }

    /**
     * @param RmaTrackingNumber $trackingNumber
     * @return bool
     */
    public function delete(RmaTrackingNumber $trackingNumber): bool
    {
        $trackingNumber->delete();
        return true;
    }
}
