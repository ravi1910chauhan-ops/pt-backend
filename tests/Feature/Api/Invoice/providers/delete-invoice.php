<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

use Database\Seeders\InvoiceTableSeeder;

return [
    'success' => [
        [
            'dataComment' => 'Success invoice delete',
            'request' => [
                'id' => InvoiceTableSeeder::INVOICE_1,
            ],
            'response' => [],
            'responseType' => []
        ],
    ],
    'validation' => [
        [
            'dataComment' => 'Delete invoice with empty id',
            'request' => [
                'id' => '',
            ]
        ],
        [
            'dataComment' => 'Delete invoice with incorrect id type',
            'request' => [
                'id' => 'test',
            ],
        ],
        [
            'dataComment' => 'Delete invoice with not exist id',
            'request' => [
                'id' => 999999,
            ],
        ]
    ]
];
