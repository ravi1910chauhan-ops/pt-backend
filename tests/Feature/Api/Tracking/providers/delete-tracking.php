<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

use App\Validators\ErrorList;
use App\Helpers\ConstantHelper;
use Database\Seeders\TrackingNumberTableSeeder;

return [
    'success' => [
        [
            'dataComment' => 'Success delete tracking number',
            'request' => [
                'id' => TrackingNumberTableSeeder::TRACKING_NUMBER_1,
            ],
        ],
    ],
    'validation' => [
        [
            'dataComment' => 'Delete tracking number with empty id',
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
            'dataComment' => 'Delete tracking number with incorrect id type',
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
            'dataComment' => 'Delete tracking number with not exist id',
            'request' => [
                'id' => 999999,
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
