<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

$stringNull = 'string|null';

return [
    'details' => [
        [
            'dataComment' => 'Success get user',
            'request' => [],
            'response' => [],
            'responseType' => [
                'code' => 'integer',
                'status' => 'string',
                'message' => 'string',
                'result.userId' => 'integer',
                'result.role' => 'integer',
                'result.email' => 'string',
                'result.wholesaler' => 'boolean',
                'result.firstName' => 'string',
                'result.lastName' => 'string',
                'result.businessName' => $stringNull,
                'result.dateOfBirth' => $stringNull,
                'result.socialSecurity' => $stringNull,
                'result.address' => 'string',
                'result.apt' => 'string',
                'result.city' => 'string',
                'result.state' => 'string',
                'result.country' => 'string',
                'result.zip' => 'string',
                'result.cellPhone' => 'string',
                'result.workPhone' => 'string',
                'result.emailVerified' => 'boolean',
                'result.phoneVerified' => 'boolean',
                'result.notificationsReceiving' => 'boolean',
                'result.totalLogins' => 'integer',
                'result.status' => 'integer',
                'result.disabled' => 'boolean',
                'result.referralSource' => 'string',
                'result.reasonForJoin' => 'integer',
                'result.createdAt' => 'integer',
                'result.updatedAt' => 'integer',
                'result.achInfo' => 'string|null',
                'result.permissions' => 'array'
            ]
        ],
    ]
];
