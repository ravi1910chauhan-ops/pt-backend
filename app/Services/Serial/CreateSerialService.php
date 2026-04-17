<?php

/**
 * Copyright © 2020 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Services\Serial;

use App\Exceptions\GeneralException;
use App\Models\Auth\User;
use App\Models\Item\Item;
use App\Models\Serial\Serial;
use App\Models\Serial\SerialHistory;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

/**
 * Class CreateSerialService
 * @package App\Services\Serial
 */
class CreateSerialService
{
    /**
     * @param array $data
     * @param User|Authenticatable $user
     * @return SerialHistory
     * @throws GeneralException
     */
    public function create(array $data, User|Authenticatable $user): ?SerialHistory
    {
        try {
            $serialHistory = DB::transaction(function () use ($data, $user) {
                /** @var Serial $serialCode */
                $serialCode = Serial::query()->where('serial', $data['serialCode'])->where('is_used', false)->first();

                $item = Item::query()->where('sku', $data['sku'])->first();

                if ($serialCode) {
                    $serialCode->delete();
                }

                /** @var Serial $newSerialCode */
                $newSerialCode = Serial::query()->create(
                    [
                        'serial' => $data['serialCode'],
                        'item_id' => $item->id,
                        'is_used' => !Arr::get($data, 'isReceipt'),
                        'created_by' => $user->id,
                    ]
                );

                $delay = env('DELAY_BEFORE_GET_RECORD');
                if ($delay > 0) {
                    usleep($delay * 1000);
                }

                $newSerialCode->refresh();
                if ($newSerialCode) {
                    /** @var SerialHistory $serialHistory */
                    $serialHistory = SerialHistory::query()->create(
                        [
                            'serial_id' => $newSerialCode->id,
                            'receipt_id' => null,
                            'invoice_id' => null,
                        ]
                    );

                    if ($delay > 0) {
                        usleep($delay * 1000);
                    }
                    $serialHistory->refresh();

                    // replacedLog

                    return $serialHistory;
                }

                return null;
            }, 10);

            return $serialHistory;
        } catch (\Exception $exception) {
            \Sentry\captureMessage($exception->getMessage());
            return null;
        }
    }
}
