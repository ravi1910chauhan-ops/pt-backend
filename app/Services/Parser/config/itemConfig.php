<?php

/**
 * Copyright © 2020 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Services\Parser\config;

use App\Models\Item\Item;

return [
    'modelClass' => 'App\Models\Item\Item',
    'uniqueField' => 'sku',
    'fieldsMap' => [
        'upc' => 'upc',
        'title' => 'title',
        'sku' => 'id',
        'cost' => 'cost',
        'price' => 'price',
        'model' => 'model',
        'brand' => 'brand',
        'asin' => 'asin',
        'description' => 'description',
        'serial_required' => 'serial required',
        'required_serial_length' => 'serial length',
        'part_number' => 'part number',
        'status' => 'active',
        'inventory' => 'inv',
        'commission' => 'commission',
        'dimension' => 'dimension',
        'color' => 'color',
        'box_quantity' => 'box qty',
        'box_weight' => 'box weight',
        'created_at' => 'created',
        'updated_at' => 'modified',
    ],
    'fieldsNotMap' => [
        'image' => 'image',
        'upc_link' => 'upc',
    ],
    'fieldsValueMap' => [
        'status' => [
            '1' => Item::STATUS_ENABLED,
            '' => Item::STATUS_DISABLED,
        ],
        'serial_required' => [
            '1' => true,
            '' => false,
        ],
    ],
    'fieldsFilters' => [
        'upc' => [
            'filterUpc',
        ],
        'dimension' => [
            'filterDimension',
        ],
        'model' => [
            'filterString',
        ],
        'cost' => [
            'filterFloat',
        ],
        'inventory' => [
            'filterInteger',
        ],
        'required_serial_length' => [
            'filterInteger',
        ],
        'serial_required' => [
            'filterBoolStrict',
        ],
        'commission' => [
            'filterFloat',
        ],
        'price' => [
            'filterFloat',
        ],
        'box_quantity' => [
            'filterFloat',
        ],
        'box_weight' => [
            'filterFloat',
        ],
        'created_at' => [
            'filterCurrentTimestamp',
        ],
        'updated_at' => [
            'filterCurrentTimestamp',
        ],
    ],
    'fieldsMapCallable' => [
        [
            'fieldName' => 'sync',
            'fieldValueFrom' => 'created',
            'filterType' => 'assign',
            'callable' => function (string $fieldName, string $fieldValueFrom, mixed $model) {
                return false;
            },
        ],
    ],
];
