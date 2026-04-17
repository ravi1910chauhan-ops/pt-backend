<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

use App\Helpers\ConstantHelper;
use App\Validators\ErrorList;

return [
    'validation' => [
        [
            'dataComment' => 'Sync with empty field types',
            'request' => [
                'entityType' => '',
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'entityType',
                        'message' => "Entity type cannot be blank.",
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                ]
            ],
        ],
        [
            'dataComment' => 'Sync with wrong data types',
            'request' => [
                'entityType' => '11',
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'entityType',
                        'message' => "The selected entity type is invalid.",
                        'code' => ErrorList::IN_INVALID,
                    ],
                ]
            ],
        ]
    ],
];
