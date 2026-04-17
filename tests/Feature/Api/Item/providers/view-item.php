<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

$anyNumber = 'integer|float|null';
$anyInteger = 'integer|null';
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
                'result.sku' => 'string',
                'result.title' => 'string',
                'result.cost' => 'integer|double|number|null',
                'result.inventory' => $anyInteger,
                'result.totalCost' => $anyInteger,
                'result.doubleVerify' => 'boolean',
                'result.serialRequired' => 'boolean',
                'result.sellercloudSerialRequired' => 'boolean',
                'result.images' => 'array|null',
                'result.upc' => 'string|null',
                'result.upcLink' => $anyString,
                'result.model' => $anyString,
                'result.partNumber' => $anyString,
                'result.brand' => $anyString,
                'result.asin' => $anyString,
                'result.requiredSerialLength' => $anyInteger,
                'result.description' => $anyString,
                'result.color' => $anyString,
                'result.dimension' => $anyString,
                'result.weight' => $anyInteger,
                'result.price' => 'integer|double|number|null',
                'result.calculatedCost' => $anyInteger,
                'result.commission' => 'integer|double|number|null',
                'result.boxQuantity' => $anyInteger,
                'result.boxWeight' => $anyInteger,
                'result.status' => 'integer',
                'result.hasReceipts' => 'boolean',
                'result.hasInvoices' => 'boolean',
                'result.boxType.id' => 'integer',
                'result.boxType.name' => 'string',
                'result.boxType.length' => 'double|integer',
                'result.boxType.width' => 'double|integer',
                'result.boxType.height' => 'double|integer',
                'result.boxType.createdAt' => 'integer',
                'result.boxType.updatedAt' => 'integer',
                'result.createdAt' => 'integer',
                'result.updatedAt' => 'integer',
            ]
        ]
    ]
];
