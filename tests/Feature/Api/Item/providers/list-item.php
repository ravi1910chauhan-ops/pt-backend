<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

$anyNumber = 'integer|float|double|null';
$anyInteger = 'integer|null';
$anyString = 'string|null';

return [
    'success' => [
        [
            'dataComment' => 'Success item list',
            'request' => [],
            'response' => [],
            'responseType' => [
                'code' => 'integer',
                'status' => 'string',
                'message' => 'string',
                'result.0.id' => 'integer',
                'result.0.images' => 'array|null',
                'result.0.sku' => 'string',
                'result.0.status' => 'integer',
                'result.0.upc' => $anyString,
                'result.0.upcLink' => $anyString,
                'result.0.cost' => $anyNumber,
                'result.0.commission' => $anyNumber,
                'result.0.inventory' => $anyInteger,
                'result.0.canBeDeleted' => 'boolean',
                'result.0.title' => 'string',
                'result.0.model' => $anyString,
                '_meta.pagination.totalCount' => 'integer',
                '_meta.pagination.pageCount' => 'integer',
                '_meta.pagination.currentPage' => 'integer',
                '_meta.pagination.perPage' => 'integer',
            ]
        ],
    ]
];
