<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Services\Item;

use App\Models\Item\Item;

/**
 * Class EnableItemService
 * @package App\Services\Item
 */
class EnableItemService
{
    /**
     * @param Item $item
     * @param bool $data
     * @return bool
     */
    public function enable(Item $item, bool $data): bool
    {
        $item->status = $data === false
            ? Item::STATUS_DISABLED : Item::STATUS_ENABLED;

        // clear receive_by_date if activating item and receive_by_date is in the past
        if ($item->status == Item::STATUS_ENABLED) {
            if (!empty($item->receive_by_date) && $item->receive_by_date < time()) {
                $item->receive_by_date = null;
            }
        }

        return $item->save();
    }
}
