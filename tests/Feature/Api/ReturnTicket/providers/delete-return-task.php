<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

return [
    'success' => [
        [
            'dataComment' => 'Success return task delete',
            'request' => [],
            'response' => [],
            'responseType' => []
        ],
    ],
    'notFound' => [
        [
            'dataComment' => 'Delete with empty id',
            'request' => [
                'id' => ''
            ],
            'response' => []
        ],
        [
            'dataComment' => 'Delete with incorrect id',
            'request' => [
                'id' => 'test'
            ],
            'response' => []
        ],
        [
            'dataComment' => 'Delete not exist id',
            'request' => [
                'id' => 999
            ],
            'response' => []
        ],
    ]
];
