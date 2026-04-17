<?php

/**
 * Copyright © 2020 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Services\Parser\config;

$data = [
    'tables' => [
        'items' => include('itemConfig.php'),
    ],
    'modelsRelationsFilters' => [
        [
            'modelClass' => 'App\Models\Item\Item',
            'filterType' => 'void',
            'filterName' => 'filterUploadImage',
            'filterFieldNotMapped' => 'image',
            'tableName' => 'items',
            'source' => 'https://www.pointsmaker.com/Local/pointsmaker.com/Resources/',
        ],
        [
            'modelClass' => 'App\Models\Item\Item',
            'filterType' => 'void',
            'filterName' => 'filterBuildUpcUrl',
            'filterFieldNotMapped' => 'upc',
            'source' => 'https://www.upcitemdb.com/upc/',
        ],
    ],
];

$data['tables']['items']['fieldsMapCallable'] = [
    [
        'fieldName' => 'sync',
        'fieldValueFrom' => 'created',
        'filterType' => 'assign',
        'callable' => function (string $fieldName, string $fieldValueFrom, mixed $model) {
            return true;
        },
    ],
];

return $data;
