<?php

/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

use App\Models\Ticket\Ticket;
use App\Helpers\ConstantHelper;
use App\Validators\ErrorList;

$responseType = [
    'code' => 'integer',
    'status' => 'string',
    'message' => 'string',
    'result.id' => 'integer',
    'result.buyer' => 'array',
    'result.buyer.id' => 'integer',
    'result.buyer.uid' => 'integer',
    'result.buyer.firstName' => 'null|string',
    'result.buyer.lastName' => 'null|string',
    'result.buyer.address' => 'null|string',
    'result.buyer.address2' => 'null|string',
    'result.buyer.apt' => 'null|string',
    'result.buyer.city' => 'null|string',
    'result.buyer.state' => 'null|string',
    'result.buyer.country' => 'null|string',
    'result.buyer.zip' => 'null|string',
    'result.buyer.cellPhone' => 'null|string',
    'result.buyer.email' => 'string',
    'result.buyer.wholesaler' => 'boolean',
    'result.employee' => 'array',
    'result.employee.id' => 'integer|null',
    'result.employee.uid' => 'integer|null',
    'result.employee.firstName' => 'null|string',
    'result.employee.lastName' => 'null|string',
    'result.types' => 'array',
    'result.title' => 'string',
    'result.description' => 'string',
    'result.priority' => 'integer',
    'result.status' => 'integer',
    'result.createdByAdmin' => 'boolean',
    'result.createdBy' => 'array',
    'result.createdBy.uid' => 'integer|null',
    'result.createdBy.firstName' => 'null|string',
    'result.createdBy.lastName' => 'null|string',
    'result.createdBy.email' => 'string|null',
    'result.createdAt' => 'integer',
    'result.updatedAt' => 'integer',
];

return [
    'success' => [
        [
            'dataComment' => 'Success create ticket status',
            'request' => [
                'status' => Ticket::STATUS_INACTIVE
            ],
            'response' => [
                'status' => Ticket::STATUS_INACTIVE
            ],
            'responseType' => $responseType
        ],
        [
            'dataComment' => 'Success create ticket status',
            'request' => [
                'status' => Ticket::STATUS_ACTIVE
            ],
            'response' => [
                'status' => Ticket::STATUS_ACTIVE
            ],
            'responseType' => $responseType
        ],
    ],
    'validation' => [
        [
            'dataComment' => 'Check change status with empty fields',
            'request' => [
                'status' => ''
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'status',
                        'message' => 'Status cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Check change status with incorrect data type and value',
            'request' => [
                'status' => 'test'
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'status',
                        'message' => 'Status must be an integer.',
                        'code' => ErrorList::NUMBER_INTEGER_ONLY
                    ],
                    [
                        'field' => 'status',
                        'message' => 'The selected status is invalid.',
                        'code' => ErrorList::IN_INVALID
                    ]
                ]
            ]
        ],
    ]
];
