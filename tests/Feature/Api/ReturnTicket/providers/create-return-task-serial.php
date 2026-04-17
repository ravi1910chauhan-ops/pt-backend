<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
use App\Helpers\ConstantHelper;
use App\Validators\ErrorList;
use App\Models\Item\Item;
use App\Models\ReturnTask\ReturnTaskItemSerial;

/** @var ReturnTaskItemSerial $serial */
$serial = ReturnTaskItemSerial::factory(
    [
        'serial' => 'test123',
    ]
)->create();

/** @var Item $item */
$itemUPC = Item::factory(
    [
        'upc' => $upcItem = '123456789012',
        'title' => $titleItem = 'New title',
        'sku' => $scuItem = 'New-sku',
    ]
)->create();

return [
    'success' => [
        [
            'dataComment' => 'Success create return task serial',
            'request' => [
                "serial" => 'testserial123',
            ],
            'response' => [],
        ]
    ],
    'validation' => [
        [
            'dataComment' => 'Check create serial with empty fields',
            'request' => [
                'serial' => ''
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'serial',
                        'message' => 'Serial cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Check create serial with incorrect data type and value',
            'request' => [
                'serial' => 1234567890
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'serial',
                        'message' => 'The serial must be a string.',
                        'code' => ErrorList::STRING_INVALID
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Check string too long validation if “Required serial length” not set',
            'request' => [
                'serial' => str_repeat(1, 65)
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'serial',
                        'message' => 'Serial should contain at most 63 character(s).',
                        'code' => ErrorList::STRING_TOO_LONG,
                    ]
                ]
            ]
        ],
//        [
//            'dataComment' => 'Check a-z.0-9 validation',
//            'request' => [
//                'serial' => '123!'
//            ],
//            'response' => [
//                'code' => 422,
//                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
//                'result' => [
//                    [
//                        'field' => 'serial',
//                        'message' => 'Serial must contain only latin alphabet letters [a-z] and/or numbers [0-9].',
//                        'code' => ErrorList::REGULAR_EXPRESSION_INVALID,
//                    ]
//                ]
//            ]
//        ],
        [
            'dataComment' => 'Check unique Serial code',
            'request' => [
                'serial' => 'test123'
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_UNPROCESSABLE_ENTITY,
                'result' => [
                    [
                        'field' => 'serial',
                        'message' => 'Serial has already been taken.',
                        'code' => ErrorList::UNIQUE_INVALID,
                    ],
                ]
            ]
        ],
        [
            'dataComment' => 'Check UPC validation',
            'request' => [
                'serial' => $itemUPC->upc
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'serial',
                        'message' => 'Scanned value is an existing UPC. Please scan a serial number.',
                        'code' => ErrorList::EXIST_INVALID,
                    ],
                ]
            ]
        ]
    ]
];
