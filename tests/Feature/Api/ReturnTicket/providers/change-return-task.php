<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

use App\Helpers\ConstantHelper;
use App\Models\Receipt\Receipt;
use App\Models\ReturnTask\ReturnTask;
use App\Validators\ErrorList;

$responseType = [
    'code' => 'integer',
    'status' => 'string',
    'message' => 'string',
    'result.id' => 'integer',
    'result.receiptId' => 'integer',
    'result.ticketId' => 'integer|null',
    'result.warehouse' => 'array',
    'result.warehouse.id' => 'integer',
    'result.warehouse.warehouseId' => 'string',
    'result.status' => 'integer',
    'result.notes' => 'string|null',
    'result.createdBy' => 'array',
    'result.createdBy.id' => 'integer',
    'result.createdBy.uid' => 'integer',
    'result.createdBy.firstName' => 'string',
    'result.createdBy.lastName' => 'string',
    'result.createdBy.email' => 'string',
    'result.items' => 'array',
    'result.createdAt' => 'integer',
    'result.updatedAt' => 'integer',
];

$returnTaskReady = ReturnTask::factory(['status' => ReturnTask::STATUS_READY])->create();
$returnTaskHold = ReturnTask::factory(['status' => ReturnTask::STATUS_HOLD])->create();
$returnTaskTicket = ReturnTask::factory(['status' => ReturnTask::STATUS_TICKET])->create();
$returnTaskTicket2 = ReturnTask::factory(['status' => ReturnTask::STATUS_TICKET])->create();
$returnTaskLabel = ReturnTask::factory(['status' => ReturnTask::STATUS_LABEL])->create();
$returnTaskSent = ReturnTask::factory(['status' => ReturnTask::STATUS_SENT])->create();
$returnTaskVoid = ReturnTask::factory(['status' => ReturnTask::STATUS_VOID])->create();
$returnTaskDiscard = ReturnTask::factory(['status' => ReturnTask::STATUS_DISCARD])->create();

//Create receipt without buyer
$receipt = Receipt::factory(['no_buyer' => true])->create();
$returnTaskReceiptReady = ReturnTask::factory([
    'status' => ReturnTask::STATUS_READY,
    'receipt_id' => $receipt->id])->create();

return [
    // here are only couple of the successfull or not successfull cases for more see ReturnTaskStatusServiceTest.php
    'success' => [
        [
            'dataComment' => 'Success change return task status from "Ready" to "Void"',
            'returnTask' => $returnTaskReady->id,
            'request' => [
                "status" => ReturnTask::STATUS_VOID
            ],
            'response' => [],
            'responseType' => $responseType,
        ],
        [
            'dataComment' => 'Success change return task status from "Hold" to "Label"',
            'returnTask' => $returnTaskHold->id,
            'request' => [
                "status" => ReturnTask::STATUS_LABEL
            ],
            'response' => [],
            'responseType' => $responseType,
        ],
        [
            'dataComment' => 'Success change return task status from "Ticket" to "Discard"',
            'returnTask' => $returnTaskTicket->id,
            'request' => [
                "status" => ReturnTask::STATUS_DISCARD
            ],
            'response' => [],
            'responseType' => $responseType,
        ],
        [
            'dataComment' => 'Success change return task status from "Ticket" to "Add"',
            'returnTask' => $returnTaskTicket2->id,
            'request' => [
                "status" => ReturnTask::STATUS_ADD
            ],
            'response' => [],
            'responseType' => $responseType,
        ],
    ],
    // here are only couple of the successfull or not successfull cases for more see ReturnTaskStatusServiceTest.php
    'validation' => [
        [
            'dataComment' => 'Change return task with incorrect status type',
            'returnTask' => $returnTaskReady->id,
            'request' => [
                "status" => ""
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'status',
                        'message' => 'Status must be an integer.',
                        'code' => ErrorList::NUMBER_INTEGER_ONLY,
                    ],
                ]
            ]
        ],
        [
            'dataComment' => 'Change return task with incorrect status value',
            'returnTask' => $returnTaskReady->id,
            'request' => [
                "status" => 777
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'status',
                        'message' => 'The selected status is invalid.',
                        'code' => ErrorList::IN_INVALID,
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Change return task with status ready to sent',
            'returnTask' => $returnTaskReady->id,
            'request' => [
                "status" => ReturnTask::STATUS_SENT
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'status',
                        'message' => 'This change of status is prohibited.',
                        'code' => ErrorList::INVALID_RETURN_TASK_IDS_STATUS,
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Change return task with status hold to ready',
            'returnTask' => $returnTaskHold->id,
            'request' => [
                "status" => ReturnTask::STATUS_READY
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'status',
                        'message' => 'This change of status is prohibited.',
                        'code' => ErrorList::INVALID_RETURN_TASK_IDS_STATUS,
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Change return task with status ticket to ready',
            'returnTask' => $returnTaskTicket->id,
            'request' => [
                "status" => ReturnTask::STATUS_READY
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'status',
                        'message' => 'This change of status is prohibited.',
                        'code' => ErrorList::INVALID_RETURN_TASK_IDS_STATUS,
                    ]
                ]
            ]
        ]
    ]
];
