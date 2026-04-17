<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

use App\Models\ReturnTask\ReturnTask;
use App\Models\ReturnTask\ReturnTaskItem;

$sent = ReturnTask::factory()->create(['status' => ReturnTask::STATUS_READY]);

return [
    'success' => [
        [
            'dataComment' => 'Success status bulk update',
            'request' => [
                'ids' => [$sent->id],
            ],
            'response' => [
            ],
            'responseType' => [
            ]
        ]
    ],
];
