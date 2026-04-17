<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

$anyString = 'string|null';

return [
    'success' => [
        [
            'dataComment' => 'Success view item',
            'responseType' => [
                'code' => 'integer',
                'status' => 'string',
                'message' => 'string',
                'result.id' => 'integer',
                'result.trackingNumber' => 'string',
                'result.received' => 'boolean',
                'result.verified' => 'boolean',
                'result.errors' => 'boolean',
                'result.reward' => 'boolean',
                'result.rejected' => 'boolean',
                'result.notes' => 'string|null',
                'result.courierLogo' => $anyString,
                'result.createdBy' => 'array|null',
                'result.orderNumber' => $anyString,
                'result.orderAmount' => 'double|integer|null',
                'result.createdAt' => 'integer',
                'result.updatedAt' => 'integer',
            ]
        ]
    ]
];
