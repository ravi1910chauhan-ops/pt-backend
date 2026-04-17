<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

use Database\Seeders\WarehouseTableSeeder;
use App\Validators\ErrorList;
use App\Helpers\ConstantHelper;

return [
    'success' => [
        [
            'dataComment' => 'Success disable warehouse',
            'request' => [
                'id' => WarehouseTableSeeder::WAREHOUSE_3,
                'enable' => false,
            ]
        ],
        [
            'dataComment' => 'Success enable warehouse',
            'request' => [
                'id' => WarehouseTableSeeder::WAREHOUSE_3,
                'enable' => true,
            ]
        ],
    ],
    'validation' => [
        [
            'dataComment' => 'Check disable warehouse with empty fields',
            'request' => [
                'id' => '',
                'enable' => '',
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'id',
                        'message' => 'Id cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                    [
                        'field' => 'enable',
                        'message' => 'Enable cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Check disable warehouse with incorrect data type',
            'request' => [
                'id' => 'test',
                'enable' => 'test',
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' =>'id',
                        'message' => 'Id must be an integer.',
                        'code'=> ErrorList::NUMBER_INTEGER_ONLY,
                    ],
                    [
                        'field' =>'enable',
                        'message' => 'Enable must be either "true" or "false"',
                        'code'=> ErrorList::BOOLEAN_INVALID,
                    ],
                ]
            ]
        ],
        [
            'dataComment' => 'Check disable warehouse with erong user id',
            'request' => [
                'id' => 999999,
                'enable' => true,
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' =>'id',
                        'message' => 'Id is invalid.',
                        'code'=> ErrorList::EXIST_INVALID,
                    ],
                ]
            ]
        ],
    ]
];
