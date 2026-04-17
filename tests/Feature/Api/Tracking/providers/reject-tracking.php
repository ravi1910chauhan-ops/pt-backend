<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

use Database\Seeders\TrackingNumberTableSeeder;
use App\Validators\ErrorList;
use App\Helpers\ConstantHelper;

return [
    'success' => [
        [
            'dataComment' => 'Success reject tracking number',
            'request' => [
                'id' => TrackingNumberTableSeeder::TRACKING_NUMBER_2,
                'reject' => false,
            ]
        ],
        [
            'dataComment' => 'Success unreject tracking number',
            'request' => [
                'id' => TrackingNumberTableSeeder::TRACKING_NUMBER_2,
                'reject' => true,
            ]
        ],
    ],
    'validation' => [
        [
            'dataComment' => 'Check disable item with empty fields',
            'request' => [
                'id' => '',
                'reject' => '',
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
                        'field' => 'reject',
                        'message' => 'Reject cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Check disable item with incorrect data type',
            'request' => [
                'id' => 'test',
                'reject' => 'test',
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
                        'field' =>'reject',
                        'message' => 'Reject must be either "true" or "false"',
                        'code'=> ErrorList::BOOLEAN_INVALID,
                    ],
                ]
            ]
        ],
        [
            'dataComment' => 'Check disable item with wrong user id',
            'request' => [
                'id' => 999999,
                'reject' => true,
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
