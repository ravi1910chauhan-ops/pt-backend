<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

use App\Validators\ErrorList;
use App\Helpers\ConstantHelper;
use Database\Seeders\UsersTableSeeder;

return [
    'validation' => [
        [
            'dataComment' => 'Check disable user with empty fields',
            'request' => [
                'enable' => '',
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'enable',
                        'message' => 'Enable cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Check disable user with incorrect data type',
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
            'dataComment' => 'Check disable user with erong user id',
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
