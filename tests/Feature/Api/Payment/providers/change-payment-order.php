<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

return [
    'success' => [
        [
            'dataComment' => 'Success update payment +1',
            'request' => [
            ],
            'response' => [
            ],
            'responseType' => [
                'code' => 'integer',
                'status' => 'string',
                'message' => 'string',
                'result.id' => 'integer|null',
                'result.buyer' => 'array',
                'result.buyer.uid' => 'integer',
                'result.buyer.firstName' => 'string|null',
                'result.buyer.lastName' => 'string|null',
                'result.buyer.email' => 'string',
                'result.linkIcon' => 'string|null',
                'result.type' => 'integer',
                'result.amount' => 'double|integer|null',
                'result.echeckEmail' => 'string',
                'result.payToFullName' => 'string',
                'result.memo' => 'string',
                'result.achAccountNumber' => 'string|null',
                'result.routingNumber' => 'string|null',
                'result.achType' => 'integer|null',
                'result.achName' => 'string|null',
                'result.notes' => 'string',
                'result.receiptId' => 'integer|null|string',
                'result.requested' => 'integer|null',
                'result.sent' => 'integer||null',
                'result.address' => 'string|null',
                'result.address2' => 'string|null',
                'result.apt' => 'string|null',
                'result.city' => 'string|null',
                'result.state' => 'string|null',
                'result.zip' => 'integer|null',
                'result.status' => 'integer|null',
                'result.createdAt' => 'integer',
                'result.updatedAt' => 'integer'
            ]
        ]
    ],
    'notFound' => [
        [
            'dataComment' => 'Check empty id',
            'id' => '',
            'request' => []
        ],
        [
            'dataComment' => 'Check incorrect type id',
            'id' => 'test',
            'request' => []
        ],
        [
            'dataComment' => 'Check not exist id',
            'id' => 999999,
            'request' => []
        ],
    ]
];
