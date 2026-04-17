<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

return [
    'success' => [
        [
            'dataComment' => 'Success view warehouse inventory',
            'responseType' => [
                'code' => 'integer',
                'status' => 'string',
                'message' => 'string',
                'result.0.id' => 'integer',
                'result.0.sku' => 'string',
                'result.0.upc' => 'string',
                'result.0.title' => 'string',
                'result.0.cost' => 'double|integer|null',
                'result.0.inventory' => 'integer|null',
                'result.0.images' => 'array|null',
                'result.0.model' => 'string',
                'result.0.commission' => 'double|integer|null',
                'result.0.status' => 'integer',
                '_meta.pagination.totalCount' => 'integer',
                '_meta.pagination.pageCount' => 'integer',
                '_meta.pagination.currentPage' => 'integer',
                '_meta.pagination.perPage' => 'integer',
            ]
        ]
    ],
    'validation' => [
        [
            'dataComment' => 'Request with empty warehouse id',
            'request' => [
                'id' => ' '
            ]
        ],
        [
            'dataComment' => 'Request with wrong data type id',
            'request' => [
                'id' => 'test'
            ]
        ],
        [
            'dataComment' => 'Request with not exist id',
            'request' => [
                'id' => 999999
            ]
        ]
    ]
];
