<?php

/**
 * Copyright © 2020 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Services\Parser\config;

return [
    'tables' => [
        'invnetoty_adjustments' => [
            'modelClass' => 'App\Models\Inventory\InventoryAdjustment',
            'uniqueField' => 'item_id',
            'fieldsMap' => [
                'item_id' => 'id',
                'warehouse_id' => 'id',
                'quantity' => 'inv',
                'cost' => 'cost',
                'created_by' => 'id',
            ],
            'fieldsFilters' => [
                'item_id' => [
                    'filterItemIdBySku',
                ],
                'warehouse_id' => [
                    'filterDefaulWarehouseId',
                ],
                'created_by' => [
                    'filterDefaultCreatedById',
                ],
                'quantity' => [
                    'filterIntegerZero',
                ],
                'cost' => [
                    'filterFloat',
                ],
            ],
            'fieldsMapCallable' => [
                [
                    'fieldName' => 'notes',
                    'fieldValueFrom' => 'created',
                    'filterType' => 'assign',
                    'callable' => function (string $fieldName, string $fieldValueFrom, mixed $model) {
                        return 'Inventory as of '.$fieldValueFrom;
                    },
                ],
            ],
        ],
    ],
];
