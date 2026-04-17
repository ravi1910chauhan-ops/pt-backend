<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

return [
    'success' => [
        [
            'dataComment' => 'Success payment delete',
            'request' => [],
            'response' => [],
            'responseType' => []
        ],
    ],
    'validation' => [
        [
            'dataComment' => 'Delete payment with empty id',
            'request' => [
                'id' => ' ',
            ]
        ],
        [
            'dataComment' => 'Delete payment with incorrect id type',
            'request' => [
                'id' => 'test',
            ],
        ],
        [
            'dataComment' => 'Delete payment with not exist id',
            'request' => [
                'id' => 999999,
            ],
        ]
    ]
];
