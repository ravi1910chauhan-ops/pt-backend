<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

use App\Helpers\ConstantHelper;
use App\Models\BoxType\BoxType;
use App\Validators\ErrorList;
use Database\Seeders\ItemTableSeeder;
use Illuminate\Support\Str;

$anyNumber = 'integer|double|float|null';
$anyString = 'string|null';
$boxType = BoxType::factory()->create();

return [
    'success' => [
        [
            'dataComment' => 'Success update warehouse',
            'request' => [
                "sku" => "test 123456",
                "title" => "test 123456",
                "cost" => 0.5,
                "doubleVerify" => true,
                "serialRequired" => true,
                "sellercloudSerialRequired" => true,
                "upc" => "123456789012",
                "model" => "string",
                "partNumber" => "string",
                "brand" => "string",
                "asin" => "string",
                "requiredSerialLength" => 10,
                "description" => "string",
                "color" => "string",
                "dimension" => "10.5 - 50.2 - 45.4",
                "weight" => 50,
                "price" => 0.05,
                "commission" => 0.5,
                'boxTypeId' => $boxType->id,
                "boxQuantity" => 2,
                "boxWeight" => 10,
                'sync' => true,
            ],
            'response' => [
                ['id' => ItemTableSeeder::ITEM_1],
                [ // check boxType
                    'id' => $boxType->id,
                    'name' => $boxType->name,
                    'length' => $boxType->length,
                    'width' => $boxType->width,
                    'height' => $boxType->height,
                ]
            ],
            'responseType' => [
                'code' => 'integer',
                'status' => 'string',
                'message' => 'string',
                'result.id' => 'integer',
                'result.sku' => 'string',
                'result.title' => 'string',
                'result.images' => 'array|null',
                'result.cost' => $anyNumber,
                'result.inventory' => $anyNumber,
                'result.totalCost' => $anyNumber,
                'result.doubleVerify' => 'boolean',
                'result.serialRequired' => 'boolean',
                'result.sellercloudSerialRequired' => 'boolean',
                'result.upc' => 'string',
                'result.upcLink' => $anyString,
                'result.model' => $anyString,
                'result.partNumber' => $anyString,
                'result.brand' => $anyString,
                'result.asin' => $anyString,
                'result.requiredSerialLength' => 'integer',
                'result.description' => $anyString,
                'result.color' => $anyString,
                'result.dimension' => $anyString,
                'result.weight' => $anyNumber,
                'result.price' => $anyNumber,
                'result.commission' => $anyNumber,
                'result.boxType.id' => 'integer',
                'result.boxType.name' => 'string',
                'result.boxType.length' => 'integer|double',
                'result.boxType.width' => 'integer|double',
                'result.boxType.height' => 'integer|double',
                'result.boxType.createdAt' => 'integer',
                'result.boxType.updatedAt' => 'integer',
                'result.boxQuantity' => $anyNumber,
                'result.boxWeight' => $anyNumber,
                'result.status' => 'integer',
                'result.createdAt' => 'integer',
                'result.updatedAt' => 'integer',
            ]
        ],
        [
            'dataComment' => 'Success update boxtype null',
            'request' => [
                "sku" => "test 123456",
                "title" => "test 123456",
                "cost" => 0.5,
                "doubleVerify" => true,
                "serialRequired" => true,
                "upc" => "123456789012",
                "model" => "string",
                "partNumber" => "string",
                "brand" => "string",
                "asin" => "string",
                "requiredSerialLength" => 10,
                "description" => "string",
                "color" => "string",
                "dimension" => "10.5 - 50.2 - 45.4",
                "weight" => 50,
                "price" => 0.05,
                "commission" => 0.5,
                'boxTypeId' => null,
                "boxQuantity" => 2,
                "boxWeight" => 10,
                'sync' => true,
            ],
            'response' => [
                [ // check boxType
                    'boxType' => null,
                ]
            ],
            'responseType' => [
                'code' => 'integer',
                'status' => 'string',
                'message' => 'string',
                'result.id' => 'integer',
            ]
        ],
    ],
    'successImage' => [
        [
            'dataComment' => 'Success update warehouse',
            'request' => [
                'file' => 'image.jpg',
            ],
        ],
    ],
    'validation' => [
        [
            'dataComment' => 'Check update item with empty fields',
            'request' => [
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'sku',
                        'message' => 'Sku cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE
                    ],
                    [
                        'field' => 'title',
                        'message' => 'Title cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                ]
            ]
        ],
        [
            'dataComment' => 'Check update inventory with incorrect data type',
            'request' => [
                "sku" => 1234567890,
                "title" => 111,
                "cost" => "test",
                "doubleVerify" => "test",
                "serialRequired" => "test",
                "sellercloudSerialRequired" => "test",
                "upc" => 123,
                "model" => 444,
                "partNumber" => 555,
                "brand" => 666,
                "asin" => 777,
                "requiredSerialLength" => "test",
                "description" => 888,
                "color" => 999,
                "dimension" => 10,
                "weight" => "test",
                "price" => "test",
                "commission" => "test",
                "boxQuantity" => "test",
                "boxWeight" => "test",
                'sync' => 123
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'sku',
                        'message' => 'The sku must be a string.',
                        'code' => ErrorList::STRING_INVALID
                    ],
                    [
                        'field' => 'title',
                        'message' => 'The title must be a string.',
                        'code' => ErrorList::STRING_INVALID
                    ],
                    [
                        'field' => 'cost',
                        'message' => 'Cost must be a number.',
                        'code' => ErrorList::NUMBER_INVALID
                    ],
                    [
                        'field' => 'doubleVerify',
                        'message' => 'Double verify must be either "true" or "false"',
                        'code' => ErrorList::BOOLEAN_INVALID
                    ],
                    [
                        'field' => 'serialRequired',
                        'message' => 'Serial required must be either "true" or "false"',
                        'code' => ErrorList::BOOLEAN_INVALID
                    ],
                    [
                        'field' => 'sellercloudSerialRequired',
                        'message' => 'Sellercloud serial required must be either "true" or "false"',
                        'code' => ErrorList::BOOLEAN_INVALID
                    ],
                    [
                        'field' => 'upc',
                        'message' => 'The upc must be between 11 and 15 digits.',
                        'code' => ErrorList::DIGITS_BETWEEN
                    ],
                    [
                        'field' => 'model',
                        'message' => 'The model must be a string.',
                        'code' => ErrorList::STRING_INVALID
                    ],
                    [
                        'field' => 'partNumber',
                        'message' => 'The part number must be a string.',
                        'code' => ErrorList::STRING_INVALID
                    ],
                    [
                        'field' => 'brand',
                        'message' => 'The brand must be a string.',
                        'code' => ErrorList::STRING_INVALID
                    ],
                    [
                        'field' => 'asin',
                        'message' => 'The asin must be a string.',
                        'code' => ErrorList::STRING_INVALID
                    ],
                    [
                        'field' => 'requiredSerialLength',
                        'message' => 'Required serial length must be an integer.',
                        'code' => ErrorList::NUMBER_INTEGER_ONLY
                    ],
                    [
                        'field' => 'description',
                        'message' => 'The description must be a string.',
                        'code' => ErrorList::STRING_INVALID
                    ],
                    [
                        'field' => 'color',
                        'message' => 'The color must be a string.',
                        'code' => ErrorList::STRING_INVALID
                    ],
                    [
                        'field' => 'dimension',
                        'message' => 'The dimension must be a string.',
                        'code' => ErrorList::STRING_INVALID
                    ],
                    [
                        'field' => 'dimension',
                        'message' => 'The dimension must be in the format 00.00-00.00-00.00.',
                        'code' => ErrorList::VALID_DIMENSION
                    ],
                    [
                        'field' => 'weight',
                        'message' => 'Weight must be a number.',
                        'code' => ErrorList::NUMBER_INVALID
                    ],
                    [
                        'field' => 'price',
                        'message' => 'Price must be a number.',
                        'code' => ErrorList::NUMBER_INVALID
                    ],
                    [
                        'field' => 'commission',
                        'message' => 'Commission must be a number.',
                        'code' => ErrorList::NUMBER_INVALID
                    ],
                    [
                        'field' => 'boxQuantity',
                        'message' => 'Box quantity must be an integer.',
                        'code' => ErrorList::NUMBER_INTEGER_ONLY
                    ],
                    [
                        'field' => 'boxWeight',
                        'message' => 'Box weight must be a number.',
                        'code' => ErrorList::NUMBER_INVALID
                    ],
                    [
                        "code" => ErrorList::BOOLEAN_INVALID,
                        "field" => "sync",
                        "message" => "Sync must be either \"true\" or \"false\""
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Check string too long and number too big validation',
            'request' => [
                "sku" => "test",
                "title" => Str::random(300),
                "cost" => 10000000,
                "model" => Str::random(100),
                "partNumber" => Str::random(100),
                "brand" => Str::random(100),
                "asin" => Str::random(100),
                "requiredSerialLength" => 50,
                'upc' => 123456789123456789,
                "description" => Str::random(3000),
                "color" => Str::random(100),
                "weight" => 3000,
                "price" => 10000000,
                "commission" => 10000000,
                "boxQuantity" => 10000,
                "boxWeight" => 3000
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        "code" => ErrorList::STRING_TOO_LONG,
                        "field" => "title",
                        "message" => "Title should contain at most 255 character(s)."
                    ],
                    [
                        "code" => ErrorList::NUMBER_TOO_BIG,
                        "field" => "cost",
                        "message" => "Cost must be no greater than 1000000."
                    ],
                    [
                        "code" => ErrorList::DIGITS_BETWEEN,
                        "field" => "upc",
                        "message" => "The upc must be between 11 and 15 digits."
                    ],
                    [
                        "code" => ErrorList::STRING_TOO_LONG,
                        "field" => "model",
                        "message" => "Model should contain at most 55 character(s)."
                    ],
                    [
                        "code" => ErrorList::STRING_TOO_LONG,
                        "field" => "partNumber",
                        "message" => "Part number should contain at most 55 character(s)."
                    ],
                    [
                        "code" => ErrorList::STRING_TOO_LONG,
                        "field" => "brand",
                        "message" => "Brand should contain at most 55 character(s)."
                    ],
                    [
                        "code" => ErrorList::STRING_TOO_LONG,
                        "field" => "asin",
                        "message" => "Asin should contain at most 55 character(s)."
                    ],
                    [
                        "code" => ErrorList::NUMBER_TOO_BIG,
                        "field" => "requiredSerialLength",
                        "message" => "Required serial length must be no greater than 40."
                    ],
                    [
                        "code" => ErrorList::STRING_TOO_LONG,
                        "field" => "description",
                        "message" => "Description should contain at most 2048 character(s)."
                    ],
                    [
                        "code" => ErrorList::STRING_TOO_LONG,
                        "field" => "color",
                        "message" => "Color should contain at most 55 character(s)."
                    ],
                    [
                        "code" => ErrorList::NUMBER_TOO_BIG,
                        "field" => "weight",
                        "message" => "Weight must be no greater than 2000."
                    ],
                    [
                        "code" => ErrorList::NUMBER_TOO_BIG,
                        "field" => "price",
                        "message" => "Price must be no greater than 1000000."
                    ],
                    [
                        "code" => ErrorList::NUMBER_TOO_BIG,
                        "field" => "commission",
                        "message" => "Commission must be no greater than 1000000."
                    ],
                    [
                        "code" => ErrorList::NUMBER_TOO_BIG,
                        "field" => "boxQuantity",
                        "message" => "Box quantity must be no greater than 1000."
                    ],
                    [
                        "code" => ErrorList::NUMBER_TOO_BIG,
                        "field" => "boxWeight",
                        "message" => "Box weight must be no greater than 2000."
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Check number too small validation',
            'request' => [
                "sku" => "test",
                "title" => "test",
                "cost" => -10,
                'upc' => 123,
                "price" => -15,
                "commission" => -20,
                "requiredSerialLength" => 1,
                "weight" => 0,
                "boxQuantity" => 0
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        "code" => ErrorList::NUMBER_TOO_SMALL,
                        "field" => "cost",
                        "message" => "Cost must be no less than 0.01."
                    ],
                    [
                        "code" => ErrorList::DIGITS_BETWEEN,
                        "field" => "upc",
                        "message" => "The upc must be between 11 and 15 digits."
                    ],
                    [
                        "code" => ErrorList::NUMBER_TOO_SMALL,
                        "field" => "requiredSerialLength",
                        "message" => "Required serial length must be no less than 2."
                    ],
                    [
                        "code" => ErrorList::NUMBER_TOO_SMALL,
                        "field" => "price",
                        "message" => "Price must be no less than 0."
                    ],
                    [
                        "code" => ErrorList::NUMBER_TOO_SMALL,
                        "field" => "commission",
                        "message" => "Commission must be no less than 0.01."
                    ],
                ]
            ]
        ],
        [
            'dataComment' => 'Check unique validation',
            'request' => [
                'sku' => 'item sku',
                'title' => 'item title',
                'upc' => '111111111111'
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        "code" => ErrorList::UNIQUE_INVALID,
                        "field" => "sku",
                        "message" => "Sku has already been taken. Entered: item sku"
                    ],
                    [
                        "code" => ErrorList::UNIQUE_INVALID,
                        "field" => "upc",
                        'message' => 'Upc has already been taken. Entered: 111111111111',
                    ],
                ]
            ]
        ]
    ],

    'validationId' => [
        [
            'dataComment' => 'Check incorrect id ',
            'id'=> 'test',
            'request' => []
        ],
        [
            'dataComment' => 'Check incorrect id ',
            'id'=> 9999999,
            'request' => []
        ],
    ],
];
