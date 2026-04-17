<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

return [
    'success' => [
        [
            'dataComment' => 'Success view warehouse',
            'responseType' => [
                'code' => 'integer',
                'status' => 'string',
                'message' => 'string',
                'result.id' => 'integer',
                'result.warehouseId' => 'string',
                'result.wholesale' => 'boolean',
                'result.default' => 'boolean',
                'result.private' => 'boolean',
                'result.virtual' => 'boolean',
                'result.defaultWholesale' => 'boolean',
                'result.address' => 'string',
                'result.address2' => 'string',
                'result.apt' => 'string',
                'result.city' => 'string',
                'result.state' => 'string',
                'result.country' => 'string',
                'result.zip' => 'integer|string',
                'result.status' => 'integer',
                'result.createdAt' => 'integer',
                'result.updatedAt' => 'integer',
            ]
        ]
    ]
];
