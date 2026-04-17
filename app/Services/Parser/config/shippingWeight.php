<?php

/**
 * Copyright © 2020 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Services\Parser\config;

return [
    'updateRecord' => true,
    'tables' => [
        'items' => [
            'modelClass' => 'App\Models\Item\Item',
            'uniqueField' => 'sku',
            'fieldsMap' => [
                'sku' => 'item',
            ],
            'fieldsFilters' => [
            ],
        ],
    ],
];
