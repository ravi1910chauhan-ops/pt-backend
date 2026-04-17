<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

return [
    'list' => [
        [
            'dataComment' => 'Success get user list',
            'request' => [],
            'response' => [],
            'responseType' => [
                'code' => 'integer',
                'status' => 'string',
                'message' => 'string',
                'result.0.userId' => 'integer',
                'result.0.role' => 'integer',
                'result.0.email' => 'string',
                'result.0.wholesaler' => 'boolean',
                'result.0.firstName' => 'string',
                'result.0.lastName' => 'string',
                'result.0.businessName' => 'string|null',
                'result.0.address' => 'string',
                'result.0.apt' => 'string',
                'result.0.city' => 'string',
                'result.0.state' => 'string',
                'result.0.country' => 'string',
                'result.0.zip' => 'string',
                'result.0.cellPhone' => 'string',
                'result.0.workPhone' => 'string',
                'result.0.emailVerified' => 'boolean',
                'result.0.phoneVerified' => 'boolean',
                'result.0.notificationsReceiving' => 'boolean',
                'result.0.totalLogins' => 'integer',
                'result.0.status' => 'integer',
                'result.0.disabled' => 'boolean',
                'result.0.createdAt' => 'integer',
                'result.0.updatedAt' => 'integer',
                '_meta.pagination.totalCount' => 'integer',
                '_meta.pagination.pageCount' => 'integer',
                '_meta.pagination.currentPage' => 'integer',
                '_meta.pagination.perPage' => 'integer',
            ]
        ],
    ]
];
