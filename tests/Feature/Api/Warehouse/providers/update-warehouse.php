<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

use App\Validators\ErrorList;
Use App\Helpers\ConstantHelper;
use Illuminate\Support\Str;
use App\Models\Warehouse\Warehouse;

$country = 'US';
$city = 'New York';
$state = 'AL';

Warehouse::factory(['warehouse_id' => $warehouse_id = 'New123'])->create();

return [
    'success' => [
        [
            'dataComment' => 'Success update warehouse',
            'request' => [
                'warehouseId' => 'Test123',
                'wholesale' => false,
                'default' => false,
                'virtual' => false,
                'private' => false,
                'defaultWholesale' => false,
                'address' => 'address',
                'address2' => 'address2',
                'apt' => '123',
                'country' => $country,
                'city' => $city,
                'state' => $state,
                'zip' => 12345,
            ],
            'response' => [
                ['warehouseId' => 'Test123'],
                ['address' => 'address'],
                ['address2' => 'address2'],
                ['apt' => '123'],
                ['city' => $city],
                ['state' => $state],
                ['country' => $country],
                ['zip' => 12345],
            ],
            'responseType' => [
                'code' => 'integer',
                'status' => 'string',
                'message' => 'string',
                'result.id' => 'integer',
                'result.warehouseId' => 'string',
                'result.wholesale' => 'boolean',
                'result.default' => 'boolean',
                'result.private' => 'boolean',
                'result.virtual' => 'boolean',
                'result.defaultWholesale' => 'boolean',
                'result.address' => 'string',
                'result.address2' => 'string',
                'result.apt' => 'string',
                'result.city' => 'string',
                'result.state' => 'string',
                'result.country' => 'string',
                'result.zip' => 'integer|string',
                'result.status' => 'integer',
                'result.createdAt' => 'integer',
                'result.updatedAt' => 'integer',
            ]
        ]
    ],
    'validation' => [
        [
            'dataComment' => 'Check update user with empty fields',
            'request' => [
                "warehouseId" => "",
                "address" => "",
                "city" => "",
                "state" => "",
                "country" => "",
                "zip" => ""
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'warehouseId',
                        'message' => 'Warehouse id cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE
                    ],
                    [
                        'field' => 'address',
                        'message' => 'Address cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                    [
                        'field' => 'city',
                        'message' => 'City cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                    [
                        'field' => 'state',
                        'message' => 'State cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                    [
                        'field' => 'country',
                        'message' => 'Country cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                    [
                        'field' => 'zip',
                        'message' => 'Zip cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ],
                ]
            ]
        ],
        [
            'dataComment' => 'Check update user with incorrect data type and value',
            'request' => [
                'warehouseId' => 111,
                'wholesale' => "test",
                'default' => 'test2',
                'virtual' => 'test3',
                'private' => 'test4',
                'defaultWholesale' => 'test5',
                'address' => 222,
                'address2' => 333,
                'apt' => 444,
                'country' => 555,
                'city' => 666,
                'state' => 777,
                'zip' => 'test6',
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'warehouseId',
                        'message' => 'The warehouse id must be a string.',
                        'code' => ErrorList::STRING_INVALID
                    ],
                    [
                        'field' => 'wholesale',
                        'message' => 'Wholesale must be either "true" or "false"',
                        'code' => ErrorList::BOOLEAN_INVALID
                    ],
                    [
                        'field' => 'default',
                        'message' => 'Default must be either "true" or "false"',
                        'code' => ErrorList::BOOLEAN_INVALID
                    ],
                    [
                        'field' => 'private',
                        'message' => 'Private must be either "true" or "false"',
                        'code' => ErrorList::BOOLEAN_INVALID
                    ],
                    [
                        'field' => 'virtual',
                        'message' => 'Virtual must be either "true" or "false"',
                        'code' => ErrorList::BOOLEAN_INVALID
                    ],
                    [
                        'field' => 'defaultWholesale',
                        'message' => 'Default wholesale must be either "true" or "false"',
                        'code' => ErrorList::BOOLEAN_INVALID
                    ],
                    [
                        'field' => 'address',
                        'message' => 'The address must be a string.',
                        'code' => ErrorList::STRING_INVALID,
                    ],
                    [
                        'field' => 'address2',
                        'message' => 'The address2 must be a string.',
                        'code' => ErrorList::STRING_INVALID,
                    ],
                    [
                        'field' => 'apt',
                        'message' => 'The apt must be a string.',
                        'code' => ErrorList::STRING_INVALID,
                    ],
                    [
                        'field' => 'city',
                        'message' => 'The city must be a string.',
                        'code' => ErrorList::STRING_INVALID,
                    ],
                    [
                        'field' => 'state',
                        'message' => 'The state must be a string.',
                        'code' => ErrorList::STRING_INVALID,
                    ],
                    [
                        'field' => 'state',
                        'message' => 'State should contain at most 2 character(s).',
                        'code' => ErrorList::STRING_TOO_LONG,
                    ],
                    [
                        'field' => 'state',
                        'message' => 'State is invalid.',
                        'code' => ErrorList::EXIST_INVALID,
                    ],
                    [
                        'field' => 'country',
                        'message' => 'The country must be a string.',
                        'code' => ErrorList::STRING_INVALID,
                    ],
                    [
                        'field' => 'country',
                        'message' => 'The selected country is invalid.',
                        'code' => ErrorList::IN_INVALID,
                    ],
                    [
                        'field' => 'zip',
                        'message' => 'Zip must be a number.',
                        'code' => ErrorList::NUMBER_INVALID,
                    ],
                    [
                        'field' => 'zip',
                        'message' => 'The zip must be 5 digits.',
                        'code' => ErrorList::REQUIRED_DIGITS,
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Check string too long validation',
            'request' => [
                'warehouseId' => Str::random(500),
                "wholesale" => false,
                "address" => Str::random(105),
                "address2" => Str::random(105),
                "apt" => Str::random(15),
                "city" => Str::random(55),
                "state" => $state,
                "country" => $country,
                "zip" => 11111
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'warehouseId',
                        'message' => 'Warehouse id should contain at most 55 character(s).',
                        'code' => ErrorList::STRING_TOO_LONG,
                    ],
                    [
                        'field' => 'address',
                        'message' => 'Address should contain at most 100 character(s).',
                        'code' => ErrorList::STRING_TOO_LONG,
                    ],
                    [
                        'field' => 'address2',
                        'message' => 'Address2 should contain at most 100 character(s).',
                        'code' => ErrorList::STRING_TOO_LONG,
                    ],
                    [
                        'field' => 'apt',
                        'message' => 'Apt should contain at most 10 character(s).',
                        'code' => ErrorList::STRING_TOO_LONG,
                    ],
                    [
                        'field' => 'city',
                        'message' => 'City should contain at most 50 character(s).',
                        'code' => ErrorList::STRING_TOO_LONG,
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Check unique warehouseId',
            'request' => [
                'warehouseId' => $warehouse_id,
                'wholesale' => false,
                'address' => 'new address',
                'apt' => 'apt',
                'country' => $country ,
                'city' => $city ,
                'state' => $state,
                'zip' => 11111,
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'warehouseId',
                        'message' => 'Warehouse id has already been taken.',
                        'code' => ErrorList::UNIQUE_INVALID,
                    ],
                ]
            ]
        ],
    ],
    'validationId' => [
        [
            'dataComment' => 'Check incorrect id ',
            'id'=> 'test',
            'request' => [
                'warehouseId' => 'newId',
                'address' => 'newAddress',
                'country' => $country,
                'city' => $city,
                'state' => $state,
                'zip' => 60210,
            ]
        ],
    ]
];
