<?php

/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

return [
    'success' => [
        [
            'dataComment' => 'Success create ticket type',
            'request' => [
            ],
            'response' => [
            ],
            'responseType' => [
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
            ]
        ],
    ],
];
