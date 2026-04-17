<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

use App\Validators\ErrorList;
use App\Helpers\ConstantHelper;


return [
    'validation' => [
        [
            'dataComment' => 'Check logout with incorrect data type',
            'request' => [
                'mode' => 123,
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'mode',
                        'message' => 'The mode must be a string.',
                        'code' => ErrorList::STRING_INVALID,
                    ],
                    [
                        'field' => 'mode',
                        'message' => 'The selected mode is invalid.',
                        'code' => ErrorList::IN_INVALID,
                    ],
                ],
            ],
        ],
        [
            'dataComment' => 'Check logout with empty data',
            'request' => [
                'mode' => "",
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'mode',
                        'message' => 'The mode must be a string.',
                        'code' => ErrorList::STRING_INVALID,
                    ],
                    [
                        'field' => 'mode',
                        'message' => 'The selected mode is invalid.',
                        'code' => ErrorList::IN_INVALID,
                    ],
                ],
            ],
        ]
    ],
];
