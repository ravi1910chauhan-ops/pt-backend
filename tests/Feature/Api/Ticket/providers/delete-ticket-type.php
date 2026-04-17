<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

use Database\Seeders\TicketTypeTableSeeder;
use App\Helpers\ConstantHelper;
use App\Validators\ErrorList;

return [
    'success' => [
        [
            'dataComment' => 'Success ticket type delete',
            'request' => [
                'id' => TicketTypeTableSeeder::TYPE_2,
            ],
            'response' => [],
            'responseType' => []
        ]
    ],
    'validation' => [
        [
            'dataComment' => 'Check create type with empty fields',
            'request' => [
                'id' => ''
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'id',
                        'message' => 'Id cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Check create type with empty fields',
            'request' => [
                'id' => 999
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'id',
                        'message' => 'Id is invalid.',
                        'code' => ErrorList::EXIST_INVALID
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Check create type with incorrect data type',
            'request' => [
                "id" => "test",
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'id',
                        'message' => 'Id must be an integer.',
                        'code' => ErrorList::NUMBER_INTEGER_ONLY
                    ]
                ]
            ]
        ]
    ]
];
