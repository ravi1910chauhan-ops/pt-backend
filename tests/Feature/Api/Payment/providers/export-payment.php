<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

return [
    'success' => [
        [
            'dataComment' => 'Success payment export',
            'request' => [],
            'response' => [],
            'responseType' => [
                'code' => 'integer',
                'status' => 'string',
                'message' => 'string',
                'result' => 'array',
                'result.url' => 'string',
            ]
        ],
    ],
    'validation' => [
        [
            'dataComment' => 'Export payment with empty id',
            'request' => [
                'id' => ' ',
            ]
        ],
        [
            'dataComment' => 'Export payment with incorrect id type',
            'request' => [
                'id' => 'test',
            ],
        ],
        [
            'dataComment' => 'Export payment with not exist id',
            'request' => [
                'id' => 999999,
            ],
        ]
    ]
];
