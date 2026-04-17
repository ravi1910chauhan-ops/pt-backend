<?php

/**
 * Copyright © 2020 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Services\Parser\config;

use App\Models\CreditCharge\CreditCharge;

return [
    'tables' => [
        'credit_charges' => [
            'modelClass' => 'App\Models\CreditCharge\CreditCharge',
            'uniqueField' => 'buyer_id',
            'ignore' => [
                'ifField' => [
                    'amount' => 0,
                ],
            ],
            'fieldsMap' => [
                'buyer_id' => 'id',
                'amount' => 'balance',
                'created_at' => 'created',
                'updated_at' => 'revised',
                'created_by' => 'id',
            ],
            'fieldsFilters' => [
                'buyer_id' => [
                    'filterBuyerIdByUserId',
                ],
                'created_by' => [
                    'filterDefaultCreatedById',
                ],
            ],
            'fieldsMapCallable' => [
                [
                    'fieldName' => 'type',
                    'fieldValueFrom' => 'balance',
                    'filterType' => 'assign',
                    'callable' => function (string $fieldName, string $fieldValueFrom, mixed $model) {
                        if ((float)$fieldValueFrom < 0) {
                            return CreditCharge::TYPE_CHARGE;
                        }
                        if ((float)$fieldValueFrom > 0) {
                            return CreditCharge::TYPE_CREDIT;
                        }
                        return null;
                    },
                ],
                [
                    'fieldName' => 'notes',
                    'fieldValueFrom' => 'revised',
                    'filterType' => 'assign',
                    'callable' => function (string $fieldName, string $fieldValueFrom, mixed $model) {
                        return 'Balance as of '.$fieldValueFrom;
                    },
                ],
            ],
        ],
    ],
];
