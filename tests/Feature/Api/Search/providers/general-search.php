<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

use App\Helpers\ConstantHelper;
use App\Models\Auth\User;
use App\Models\Invoice\Invoice;
use App\Models\Item\Item;
use App\Models\Profile\UserProfile;
use App\Models\Receipt\Receipt;
use App\Models\Serial\Serial;
use App\Models\TrackingNumber\TrackingNumber;
use App\Models\Warehouse\Warehouse;
use App\Services\Receipt\CreateReceiptService;
use App\Validators\ErrorList;
use Database\Seeders\UsersTableSeeder;
use Database\Seeders\WarehouseTableSeeder;

/** @var Warehouse $warehouse */
$warehouse = Warehouse::factory(
    [
        'warehouse_id' => 'Test',
        'status' => Warehouse::STATUS_ENABLED
    ]
)->create();

/** @var Item $item */
$item = Item::factory([
    'upc' => $upc = '5648395643261',
    'sku' => $sku = 'Test1'
])->create();

/** @var User $user */
$user = User::factory([
    'email' => $email = 'user@nosend.net',
    'uid' => $uid = '973'
])->create();

UserProfile::factory([
    'user_id' => $user->id,
    'first_name' => $firstName = 'Test2',
    'last_name' => $lastName = 'Name',
    'business_name' => $businessName = "Test Business"
])->create();

/** @var Item $tracking */
$tracking = TrackingNumber::factory()->create([
    'created_by' => UsersTableSeeder::USER_BUYER,
    'created_by_buyer' => true,
]);

/** @var Serial $serial */
$serial = Serial::factory(
    [
        'item_id' => $item->id,
        'is_used' => false
    ]
)->create();

/** @var User $receiver */
$receiver = User::query()->where('id', UsersTableSeeder::USER_RECEIVER)->first();

// TODO:create 10 more receipts to check search by two numbers
// Remove this dirty hack and allow in in the search instead
Receipt::factory(10)->create();
$receipt = (new CreateReceiptService())->create(
    [
        "warehouseId" => WarehouseTableSeeder::WAREHOUSE_1,
        "deliveryMethod" => Receipt::DELIVERY_SHIP_DIRECT,
        "overrideNoTracking" => false,
        "trackingNumbers" => [
            $tracking->id
        ],
        "overrideNoBuyer" => false,
        "buyerId" => UsersTableSeeder::USER_BUYER,
        "overrideNoItems" => false,
        "items" => [
            [
                "itemId" => $item->id,
                "quantity" => $qty = 10,
                "cost" => $cost = 15,
                "commission" => 25,
                "serials" => [
                    $serial->id,
                ]
            ]
        ]
    ],
    $receiver
);

$invoice = Invoice::factory([
    "id" => 908,
    "warehouse_id" => $warehouse->id,
    "status" => Invoice::STATUS_SALES_ORDER,
    "buyer_id" => $user->id,
    "due_date" => 10,
    "notes" => $notes = "test notes"
])->create();

$strInvoiceId = (string)$invoice->id;
$strReceiptId = (string)$receipt->id;
$strTrackingNumber = (string)$tracking->tracking_number;

return [
    'list' => [
        [
            'dataComment' => 'Success general search',
            'request' => [],
            'response' => [],
            'responseType' => [
                'code' => 'integer',
                'status' => 'string',
                'message' => 'string',
                'result' => 'array',
                '_meta' => 'array',
                '_meta.pagination' => 'array',
                '_meta.pagination.totalCount' => 'integer',
                '_meta.pagination.pageCount' => 'integer',
                '_meta.pagination.currentPage' => 'integer',
                '_meta.pagination.perPage' => 'integer',
            ]
        ],
    ],
    'checkSearch' =>[
        [
            'dataComment' => 'Search upc',
            'request' => [
                'search' => $upc
            ],
            'response' => [
                ['id' => $item->id],
                ['upc' => $upc],
                ['sku' => $sku],
                ['entity' => 'item']
            ],
        ],
        [
            'dataComment' => 'Search sku',
            'request' => [
                'search' => $sku
            ],
            'response' => [
                ['id' => $item->id],
                ['sku' => $sku],
                ['upc' => $upc],
                ['entity' => 'item']
            ],
        ],
        [
            'dataComment' => 'Search first name',
            'request' => [
                'search' => $firstName
            ],
            'response' => [
                ['id' => $user->id],
                ['uid' => $uid],
                ['firstName' => $firstName],
                ['lastName' => $lastName],
                ['businessName' => $businessName],
                ['email' => $email],
                ['entity' => 'user']
            ],
        ],
        [
            'dataComment' => 'Search last name',
            'request' => [
                'search' => $lastName
            ],
            'response' => [
                ['id' => $user->id],
                ['uid' => $uid],
                ['firstName' => $firstName],
                ['lastName' => $lastName],
                ['businessName' => $businessName],
                ['email' => $email],
                ['entity' => 'user']
            ],
        ],
        [
            'dataComment' => 'Search business name',
            'request' => [
                'search' => $businessName
            ],
            'response' => [
                ['id' => $user->id],
                ['uid' => $uid],
                ['firstName' => $firstName],
                ['lastName' => $lastName],
                ['businessName' => $businessName],
                ['email' => $email],
                ['entity' => 'user']
            ],
        ],
        [
            'dataComment' => 'Search email',
            'request' => [
                'search' => $email
            ],
            'response' => [
                ['id' => $user->id],
                ['uid' => $uid],
                ['firstName' => $firstName],
                ['lastName' => $lastName],
                ['businessName' => $businessName],
                ['email' => $email],
                ['entity' => 'user']
            ],
        ],
        [
            'dataComment' => 'Search uid',
            'request' => [
                'search' => $uid
            ],
            'response' => [
                ['id' => $user->id],
                ['uid' => $uid],
                ['firstName' => $firstName],
                ['lastName' => $lastName],
                ['businessName' => $businessName],
                ['email' => $email],
                ['entity' => 'user']
            ],
        ],
        [
            'dataComment' => 'Search receipt id',
            'request' => [
                'search' => $strReceiptId
            ],
            'response' => [
                ['id' => $receipt->id],
                ['trackingNumber' => $tracking->tracking_number],
                ['entity' => 'receipt']
            ],
        ],
        [
            'dataComment' => 'Search tracking number',
            'request' => [
                'search' => $strTrackingNumber
            ],
            'response' => [
                ['id' => $receipt->id],
                ['trackingNumber' => $strTrackingNumber],
                ['entity' => 'receipt']
            ],
        ],
        [
            'dataComment' => 'Search invoice id',
            'request' => [
                'search' => $strInvoiceId
            ],
            'response' => [
                ['id' => $invoice->id],
                ['entity' => 'invoice']
            ],
        ],
        [
            'dataComment' => 'Search with two symbols',
            'request' => [
                'search' => 'te'
            ],
            'response' => [
                ['id' => $user->id],
                ['uid' => $uid],
                ['firstName' => $firstName],
                ['lastName' => $lastName],
                ['businessName' => $businessName],
                ['email' => $email],
                ['sku' => $sku],
                ['upc' => $upc],
                ['entity' => 'user'],
                ['id' => $item->id],
                ['sku' => $item->sku],
                ['upc' => $item->upc],
                ['entity' => 'item']
            ],
        ]
    ],
    'validation' => [
        [
            'dataComment' => 'Search with one symbol',
            'request' => [
                'search' => 't'
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'search',
                        'message' => 'Search should contain at least 2 character(s).',
                        'code' => ErrorList::STRING_TOO_SHORT
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Search with empty field',
            'request' => [
                'search' => ''
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'search',
                        'message' => 'Search cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE
                    ]
                ]
            ]
        ]
    ]
];
