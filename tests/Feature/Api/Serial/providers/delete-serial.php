<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

use App\Models\Serial\SerialHistory;
use Database\Seeders\SerialTableSeeder;
use App\Helpers\ConstantHelper;
use App\Validators\ErrorList;

$serialHistory = SerialHistory::factory()->create(['serial_id' => SerialTableSeeder::SERIAL_1]);

return [
    'success' => [
        [
            'dataComment' => 'Success delete serial',
            'request' => [
                'id' => $serialHistory->id,
            ],
        ],
    ],
    'validation' => [
        [
            'dataComment' => 'Delete serial with empty id',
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
            'dataComment' => 'Delete serial with incorrect id type',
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
            'dataComment' => 'Delete serial with not exist id',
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
