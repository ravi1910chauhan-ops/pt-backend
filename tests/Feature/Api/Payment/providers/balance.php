<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

$numeric_type = 'integer|double';

return [
    'success' => [
        [
            'dataComment' => 'Get balance',
            'request' => [],
            'response' => [],
            'responseType' => [
                'code' => 'integer',
                'status' => 'string',
                'message' => 'string',
                'result.total' => $numeric_type,
                'result.receipts' => $numeric_type,
                'result.credits' => $numeric_type,
                'result.charges' => $numeric_type,
                'result.invoices' => $numeric_type,
                'result.payments' => $numeric_type
            ],
        ]
    ]
];
