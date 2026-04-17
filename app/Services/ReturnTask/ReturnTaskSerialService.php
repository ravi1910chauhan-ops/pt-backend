<?php
/**
 * Copyright © 2020 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Services\ReturnTask;

use App\Models\ReturnTask\ReturnTask;
use App\Models\ReturnTask\ReturnTaskItemSerial;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Arr;

/**
 * Class ReturnTaskSerialService
 * @package App\Services\ReturnTask
 */
class ReturnTaskSerialService
{
    /**
     * @param array $data
     * @return ReturnTask|null
     */
    public function create(array $data): ?ReturnTaskItemSerial
    {
        DB::beginTransaction();
        try {
            /** @var ReturnTaskItemSerial $serial */
            $serial = ReturnTaskItemSerial::query()->create(
                [
                    'serial' => Arr::get($data, 'serial'),
                ]
            );
        } catch (Exception $exception) {
            DB::rollBack();
            return null;
        }

        DB::commit();
        return $serial;
    }
}
