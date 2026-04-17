<?php
/**
 * Copyright © 2020 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Services\BoxType;

use App\Exceptions\Services\BoxType\BoxTypeDeleteException;
use App\Models\BoxType\BoxType;
use Illuminate\Support\Arr;

/**
 * Class BoxTypeService
 */
class BoxTypeService
{
    /**
     * Creates box type from given request data
     */
    public function create(array $data): BoxType
    {
        /** @var BoxType $boxType */
        $boxType = BoxType::query()->create(
            [
                'name' => $data['name'],
                'width' => $data['width'],
                'height' => $data['height'],
                'length' => $data['length'],
            ]
        );

        return $boxType;
    }

    /**
     * Updates box type from given request data
     */
    public function update(BoxType $boxType, array $data): BoxType
    {
        $boxType->name = Arr::get($data, 'name');
        $boxType->width = Arr::get($data, 'width');
        $boxType->height = Arr::get($data, 'height');
        $boxType->length = Arr::get($data, 'length');
        $boxType->save();

        return $boxType;
    }

    /**
     * Deletes box type
     */
    public function delete(BoxType $boxType): BoxType
    {
        // box type can be deleted if it is not attached to any item
        $itemsCount = $boxType->items()->count();
        if ($itemsCount > 0) {
            throw new BoxTypeDeleteException($boxType, $itemsCount);
        }

        $boxType->delete();
        return $boxType;
    }
}
