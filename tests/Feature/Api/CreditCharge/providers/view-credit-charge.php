<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

$responseType = [
        'code' => 'integer',
        'status' => 'string',
        'message' => 'string',
        'result.id' => 'integer',
        'result.buyer' => 'array',
        'result.buyer.id' => 'integer',
        'result.buyer.uid' => 'integer',
        'result.buyer.firstName' => 'string',
        'result.buyer.lastName' => 'string',
        'result.buyer.email' => 'string',
        'result.buyer.wholesaler' => 'boolean',
        'result.type' => 'integer',
        'result.amount' => 'double|integer|null',
        'result.notes' => 'string|null',
        'result.createdBy' => 'array',
        'result.createdBy.uid' => 'integer',
        'result.createdBy.firstName' => 'string',
        'result.createdBy.lastName' => 'string',
        'result.createdBy.email' => 'string',
        'result.createdAt' => 'integer',
        'result.updatedAt' => 'integer',
    ];

return [
    'success' => [
        [
            'dataComment' => 'Success view credit charge',
            'request' => [
            ],
            'response' => [
            ],
            'responseType' => $responseType
        ]
    ],
    'validation' => [
        [
            'dataComment' => 'View credit charge with empty id',
            'request' => [
                'id' => ' ',
            ]
        ],
        [
            'dataComment' => 'View credit charge with incorrect id type',
            'request' => [
                'id' => 'test',
            ],
        ],
        [
            'dataComment' => 'View credit charge with not exist id',
            'request' => [
                'id' => 999999,
            ],
        ]
    ]
];
