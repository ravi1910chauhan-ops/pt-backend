<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

use Database\Seeders\BackupTaskTableSeeder;
use App\Validators\ErrorList;
use App\Helpers\ConstantHelper;

return [
    'success' => [
        [
            'dataComment' => 'Success restore backup',
            'request' => [
                'id' => BackupTaskTableSeeder::BACKUP_1,
            ]
        ],
    ],
    'validation' => [
        [
            'dataComment' => 'Empty id',
            'request' => [
                'id' => '',
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'id',
                        'message' => 'Id cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Wrong data type',
            'request' => [
                'id' => 'test',
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'id',
                        'message' => 'Id must be an integer.',
                        'code' => ErrorList::NUMBER_INTEGER_ONLY
                    ],
                    [
                        'field' => 'id',
                        'message' => 'The database you want to restore is not compatible with the current version of the system. To restore this backup, the previous version of the code must be redeployed. All the changes in the functionality and structure of the system after the date of the backup  will be canceled. Please contact your system administrator if you still want to restore this backup.',
                        'code' => ErrorList::CAN_RESTORE_BACKUP
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Invalid id',
            'request' => [
                'id' => 999999,
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'id',
                        'message' => 'Id is invalid.',
                        'code' => ErrorList::EXIST_INVALID
                    ],
                    [
                        'field' => 'id',
                        'message' => 'The database you want to restore is not compatible with the current version of the system. To restore this backup, the previous version of the code must be redeployed. All the changes in the functionality and structure of the system after the date of the backup  will be canceled. Please contact your system administrator if you still want to restore this backup.',
                        'code' => ErrorList::CAN_RESTORE_BACKUP
                    ]
                ]
            ]
        ],
    ],
    'validationRestore' => [
        [
            'dataComment' => 'Success restore backup',
            'request' => [
                'id' => BackupTaskTableSeeder::BACKUP_2,
            ],
            'response' => [
                'code' => 422,
                'message' => 'The given data was invalid.'
            ]
        ],
    ]
];
