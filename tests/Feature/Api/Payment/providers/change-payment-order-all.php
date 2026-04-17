<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
use App\Helpers\ConstantHelper;
use App\Validators\ErrorList;

return [
    'success' => [
        [
            'dataComment' => 'Success update payment +1',
            'request' => [
            ],
            'response' => [
            ]
        ]
    ],
    'validation' => [
        [
            'dataComment' => 'Check result with incorrect data type',
            'request' => [
                "type" => 'test',
                "createdDate" => 10,
                "sort" => 10
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'type',
                        'message' => 'Type must be an integer.',
                        'code' => ErrorList::NUMBER_INTEGER_ONLY,
                    ],
                    [
                        'field' => 'type',
                        'message' => 'The selected type is invalid.',
                        'code' => ErrorList::IN_INVALID,
                    ],
                    [
                        'field' => 'createdDate',
                        'message' => 'The created date must be a string.',
                        'code' => ErrorList::STRING_INVALID,
                    ],
                    [
                        'field' => 'sort',
                        'message' => 'The sort must be a string.',
                        'code' => ErrorList::STRING_INVALID,
                    ],
                    [
                        'field' => 'sort',
                        'message' => 'The selected sort is invalid.',
                        'code' => ErrorList::IN_INVALID,
                    ]
                ]
            ]
        ],
    ]
];
