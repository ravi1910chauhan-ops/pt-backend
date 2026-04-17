<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

return [
    'success' => [
        [
            'dataComment' => 'Success single receiving export',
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
            'dataComment' => 'View receiving pdf with empty id',
            'request' => [
                'id' => ' ',
            ]
        ],
        [
            'dataComment' => 'View receiving pdf with incorrect id type',
            'request' => [
                'id' => 'test',
            ],
        ],
        [
            'dataComment' => 'View receiving pdf with not exist id',
            'request' => [
                'id' => 999999,
            ],
        ]
    ]
];
