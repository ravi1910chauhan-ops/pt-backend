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
            'dataComment' => 'Success invoice list export',
            'request' => [],
            'response' => [],
            'responseType' => [
                'code' => 'integer',
                'status' => 'string',
                'message' => 'string',
                'result' => 'array',
                'result.url' => 'string',
            ]
        ],
    ],
];
