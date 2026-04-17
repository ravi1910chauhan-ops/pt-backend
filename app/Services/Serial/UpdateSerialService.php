<?php

/**
 * Copyright © 2020 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Services\Serial;

use App\Models\Item\Item;
use App\Models\Serial\Serial;

/**
 * Class UpdateSerialService
 * @package App\Services\Serial
 */
class UpdateSerialService
{
    /**
     * @param Serial $serial
     * @param array $data
     * @return Serial
     */
    public function update(Serial $serial, array $data): Serial
    {
        $item = Item::where('sku', $data['sku'])->first();
        $serial->update(
            [
                'serial' => $data['serialCode'],
                'item_id' => $item->id,
            ]
        );

        return $serial;
    }
}
