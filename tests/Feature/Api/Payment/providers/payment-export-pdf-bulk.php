<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */


return [
    'success' => [
        [
            'dataComment' => 'Success payment list export',
            'request' => [
                'ids' => [1],
                'type' => '1',
            ],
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
];
