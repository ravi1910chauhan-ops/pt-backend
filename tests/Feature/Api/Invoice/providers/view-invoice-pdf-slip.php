<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

return [
    'success' => [
        [
            'dataComment' => 'Success single invoice package slip export',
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
            'dataComment' => 'View invoice pdf with empty id',
            'request' => [
                'id' => ' ',
            ]
        ],
        [
            'dataComment' => 'View invoice pdf with incorrect id type',
            'request' => [
                'id' => 'test',
            ],
        ],
        [
            'dataComment' => 'View invoice pdf with not exist id',
            'request' => [
                'id' => 999999,
            ],
        ]
    ]
];
