<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

use Database\Seeders\WarehouseTableSeeder;
use App\Helpers\ConstantHelper;
use App\Validators\ErrorList;

return [
    'success' => [
        [
            'dataComment' => 'Success update inventory',
            'request' => [
                'warehouseId' => WarehouseTableSeeder::WAREHOUSE_1,
                'quantity' => 100,
                'notes' => 'test',
            ],
            'response' => [
                ['quantity' => 100]
            ]
        ]
    ],
    'validation' => [
        [
            'dataComment' => 'Check update inventory with empty fields',
            'request' => [
                'warehouseId' => '',
                'quantity' => '',
                'notes' => '',
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'warehouseId',
                        'message' => 'Warehouse id cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE
                    ],
                    [
                        'field' => 'quantity',
                        'message' => 'Quantity cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                    [
                        'field' => 'notes',
                        'message' => 'Notes cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                ]
            ]
        ],
        [
            'dataComment' => 'Check update inventory with incorrect data type',
            'request' => [
                'warehouseId' => 'test',
                'quantity' => 'test',
                'notes' => 'test',
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'warehouseId',
                        'message' => 'Warehouse id must be an integer.',
                        'code' => ErrorList::NUMBER_INTEGER_ONLY
                    ],
                    [
                        'field' => 'quantity',
                        'message' => 'Quantity must be an integer.',
                        'code' => ErrorList::NUMBER_INTEGER_ONLY
                    ],
                ]
            ]
        ],
        [
            'dataComment' => 'Check Exist validation for warehouseId',
            'request' => [
                'warehouseId' => 9999,
                'quantity' => -10,
                'notes' => 'test',
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'warehouseId',
                        'message' => 'Warehouse id is invalid.',
                        'code' => ErrorList::EXIST_INVALID,
                    ]
                ]
            ]
        ]
    ],
    'validationId' => [
        [
            'dataComment' => 'Check incorrect id ',
            'id'=> 'test',
            'request' => []
        ],
        [
            'dataComment' => 'Check incorrect id ',
            'id'=> 9999999,
            'request' => []
        ],
    ]
];
