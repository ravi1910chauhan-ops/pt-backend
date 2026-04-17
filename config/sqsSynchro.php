<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

return [
   'key' => env('AWS_SQS_SYNCHRONIZE_ACCESS_KEY_ID'),
   'secret' => env('AWS_SQS_SYNCHRONIZE_SECRET_ACCESS_KEY'),
   'queueUrl' => env('AWS_SQS_SYNCHRONIZE_QUEUE_URL'),
   'name' => env('AWS_SQS_SYNCHRONIZE_NAME'),
   'version' => env('AWS_SQS_SYNCHRONIZE_VERSION', 'latest'),
   'region' => env('AWS_SQS_SYNCHRONIZE_REGION'),
];