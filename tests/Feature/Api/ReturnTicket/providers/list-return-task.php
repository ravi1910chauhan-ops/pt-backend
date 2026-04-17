<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

return [
    'success' => [
        [
            'dataComment' => 'Success receiving list',
            'request' => [],
            'response' => [],
            'responseType' => [
                'code' => 'integer',
                'status' => 'string',
                'message' => 'string',
                'result.0.id' => 'integer',
                'result.0.receiptId' => 'integer',
                'result.0.trackingNumbers' => 'array',
                'result.0.trackingNumbers.0.id' => 'integer',
                'result.0.trackingNumbers.0.trackingNumber' => 'string',
                'result.0.trackingNumbers.0.courierLogo' => 'string|null',
                'result.0.ticketId' => 'integer|null',
                'result.0.warehouse' => 'array',
                'result.0.warehouse.id' => 'integer',
                'result.0.warehouse.warehouseId' => 'string',
                'result.0.status' => 'integer',
                'result.0.notes' => 'string|null',
                'result.0.createdBy' => 'array',
                'result.0.createdBy.id' => 'integer',
                'result.0.createdBy.uid' => 'integer',
                'result.0.createdBy.firstName' => 'string',
                'result.0.createdBy.lastName' => 'string',
                'result.0.createdBy.email' => 'string',
                'result.0.items' => 'array|null',
                'result.0.createdAt' => 'integer',
                'result.0.updatedAt' => 'integer',
                '_meta.pagination.totalCount' => 'integer|double',
                '_meta.pagination.pageCount' => 'integer',
                '_meta.pagination.currentPage' => 'integer',
                '_meta.pagination.perPage' => 'integer',
            ]
        ],
    ]
];
