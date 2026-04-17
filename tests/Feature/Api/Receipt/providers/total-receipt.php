<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

return [
    'success' => [
        [
            'dataComment' => 'Success receiving total',
            'request' => [],
            'response' => [
                [
                    'records' => 7,
                    'totalAmount' => 0
                ]
            ],
            'responseType' => [
                'code' => 'integer',
                'status' => 'string',
                'message' => 'string',
                'result' => 'array',
                'result.records' => 'integer',
                'result.totalAmount' => 'double|integer|null',
            ],
        ],
    ]
];
