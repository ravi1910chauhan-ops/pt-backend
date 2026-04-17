<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

use App\Validators\ErrorList;
use App\Helpers\ConstantHelper;
use Database\Seeders\WarehouseTableSeeder;

return [
    'success' => [
        [
            'dataComment' => 'Success delete warehouse',
            'request' => [
                'id' => WarehouseTableSeeder::WAREHOUSE_4,
            ],
        ],
    ],
    'validation' => [
        [
            'dataComment' => 'Delete warehouse with empty id',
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
            'dataComment' => 'Delete warehouse with incorrect id type',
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
            'dataComment' => 'Delete warehouse with not exist id',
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
        ],
        [
            'dataComment' => 'Delete warehouse with already deleted id',
            'request' => [
                'id' => WarehouseTableSeeder::WAREHOUSE_4,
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
