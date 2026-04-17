<?php

namespace App\Exceptions\Services\BoxType;

use App\Models\BoxType\BoxType;
use App\Models\Item\Item;
use Exception;

class BoxTypeDeleteException extends Exception
{
    public function __construct(public BoxType $boxType, public int $itemsCount)
    {
        $message = __('exceptions.backend.access.box_type.can_not_delete_has_items');
        if ($itemsCount == 1) {
            /** @var Item $item */
            $item = $boxType->items()->first();
            $message = __('exceptions.backend.access.box_type.can_not_delete_has_item', ['sku' => $item->sku]);
        }

        parent::__construct($message);
    }
}
