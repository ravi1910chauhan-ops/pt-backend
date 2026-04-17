<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

return [
    'success' => [
        [
            'dataComment' => 'Success view item',
            'responseType' => [
                'code' => 'integer',
                'status' => 'string',
                'message' => 'string',
                'result.id' => 'integer',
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
                'result.receiptId' => 'integer|null',
                'result.requested' => 'integer||null',
                'result.sent' => 'integer|null',
                'result.address' => 'string|null',
                'result.address2' => 'string|null',
                'result.apt' => 'string|null',
                'result.city' => 'string|null',
                'result.state' => 'string|null',
                'result.zip' => 'string|null',
                'result.status' => 'integer|null',
                'result.createdAt' => 'integer',
                'result.updatedAt' => 'integer'
            ]
        ]
    ],
    'validation' => [
        [
            'dataComment' => 'Check empty payment Id',
            'request' => [
                'id' => ' ',
            ]
        ],
        [
            'dataComment' => 'Check payment Id with incorrect id type',
            'request' => [
                'id' => 'test',
            ],
        ],
        [
            'dataComment' => 'Check payment Id with not exist id',
            'request' => [
                'id' => 999999,
            ],
        ]
    ]
];
