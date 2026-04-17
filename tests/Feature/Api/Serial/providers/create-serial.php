<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

use App\Helpers\ConstantHelper;
use App\Helpers\RandomHelper;
use App\Models\Item\Item;
use App\Models\Serial\Serial;
use App\Validators\ErrorList;
use Database\Seeders\ItemTableSeeder;

/** @var Item $item */
$item = Item::where('id', ItemTableSeeder::ITEM_7)->first();
$itemValidation = Item::factory(['required_serial_length' => null])->create();
$serialCode = Serial::factory(['serial' => 'test', 'is_used' => true])->create();

/** @var Item $item */
$itemUPC = Item::factory(
    [
        'upc' => $upcItem = '123456789012',
        'title' => $titleItem = 'New title',
        'sku' => $scuItem = 'New-sku',
    ]
)->create();

$responseType = [
    'code' => 'integer',
    'status' => 'string',
    'message' => 'string',
    'result.id' => 'integer',
    'result.serial' => 'string',
    'result.sku' => 'string',
    'result.receiptId' => 'integer|null',
    'result.invoiceId' => 'integer|null',
    'result.buyer' => 'array|null',
    'result.buyer.id' => 'integer|null',
    'result.buyer.uid' => 'integer|null',
    'result.buyer.firstName' => 'string|null',
    'result.buyer.lastName' => 'string|null',
    'result.buyer.email' => 'string|null',
    'result.createdAt' => 'integer',
    'result.updatedAt' => 'integer',
    'result.createdBy' => 'array',
    'result.createdBy.uid' => 'integer',
    'result.createdBy.firstName' => 'string',
    'result.createdBy.lastName' => 'string',
    'result.createdBy.email' => 'string',
];

return [
    'success' => [
        [
            'dataComment' => 'Success create serial',
            'request' => [
                'serialCode' => $serial = RandomHelper::generateSerial($item->required_serial_length),
                'sku' => $item->sku,
            ],
            'response' => [
                ['serial' => $serial],
                ['sku' => $item->sku]
            ],
            'responseType' => $responseType
        ]
    ],
    'successReceiver' => [
        [
            'dataComment' => 'Success create tracking number',
            'request' => [
                'serialCode' => $serial = RandomHelper::generateSerial($item->required_serial_length),
                'sku' => $item->sku,
                "isReceipt" => true
            ],
            'response' => [
                ['serial' => $serial],
                ['sku' => $item->sku]
            ],
            'responseType' => $responseType
        ]
    ],
    'validation' => [
        [
            'dataComment' => 'Check create serial with empty fields',
            'request' => [
                'serialCode' => '',
                'sku' => '',
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'serialCode',
                        'message' => 'Serial code cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE
                    ],
                    [
                        'field' => 'sku',
                        'message' => 'Sku cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                ]
            ]
        ],
        [
            'dataComment' => 'Check create serial with incorrect data type and value',
            'request' => [
                'serialCode' => 1234567890,
                'sku' => 1234567890,

            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'serialCode',
                        'message' => 'The serial code must be a string.',
                        'code' => ErrorList::STRING_INVALID
                    ],
                    [
                        'field' => 'sku',
                        'message' => 'The sku must be a string.',
                        'code' => ErrorList::STRING_INVALID
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Check string too long validation if “Required serial length” set',
            'request' => [
                'serialCode' => str_repeat(1, 65),
                'sku' => $item->sku,
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'serialCode',
                        'message' => 'The serial code must be '. $item->required_serial_length .' characters. Entered: '.str_repeat(1, 65),
                        'code' => ErrorList::STRING_SIZE,
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Check string too long validation if “Required serial length” not set',
            'request' => [
                'serialCode' => str_repeat(1, 65),
                'sku' => $itemValidation->sku,
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'serialCode',
                        'message' => 'Serial code should contain at most 63 character(s).',
                        'code' => ErrorList::STRING_SIZE,
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Check a-z.0-9- validation',
            'request' => [
                'serialCode' => '123!',
                'sku' => $itemValidation->sku,
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'serialCode',
                        'message' => 'Serial code must contain only "-" symbol,'.
                            ' latin alphabet letters [a-z] and/or numbers [0-9].',
                        'code' => ErrorList::REGULAR_EXPRESSION_INVALID,
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Check unique Serial code',
            'request' => [
                'serialCode' => 'test',
                'sku' => $itemValidation->sku,
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_UNPROCESSABLE_ENTITY,
                'result' => [
                    [
                        'field' => 'serialCode',
                        'message' => 'Serial test has already been taken.',
                        'code' => ErrorList::UNIQUE_INVALID,
                    ],
                ]
            ]
        ],
        [
            'dataComment' => 'Check UPC validation',
            'request' => [
                'serialCode' => $itemUPC->upc,
                'sku' => $itemValidation->sku,
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'serialCode',
                        'message' => 'Scanned value is an existing UPC. Please scan a serial number. Entered: '.$itemUPC->upc,
                        'code' => ErrorList::EXIST_INVALID,
                    ],
                ]
            ]
        ]
    ]
];
