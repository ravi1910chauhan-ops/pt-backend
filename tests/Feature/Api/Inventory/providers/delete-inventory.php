<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

use Database\Seeders\InventoryAdjustmentTableSeeder;
use App\Helpers\ConstantHelper;
use App\Validators\ErrorList;

return [
    'success' => [
        [
            'dataComment' => 'Success delete inventory adjustment',
            'request' => [
                'id' => InventoryAdjustmentTableSeeder::INVENTORY_1,
            ],
        ],
    ],
    'validation' => [
        [
            'dataComment' => 'Delete inventory adjustment with empty id',
            'request' => [
                'id' => '',
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'id',
                        'message' => 'Id cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE
                    ],
                ]
            ]
        ],
        [
            'dataComment' => 'Delete inventory adjustment with incorrect id type',
            'request' => [
                'id' => 'test',
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'id',
                        'message' => 'Id must be an integer.',
                        'code' => ErrorList::NUMBER_INTEGER_ONLY
                    ],
                ]
            ]
        ],
        [
            'dataComment' => 'Delete inventory adjustment with not exist id',
            'request' => [
                'id' => 99999,
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'id',
                        'message' => 'Id is invalid.',
                        'code' => ErrorList::EXIST_INVALID
                    ],
                ]
            ]
        ]
    ]
];
