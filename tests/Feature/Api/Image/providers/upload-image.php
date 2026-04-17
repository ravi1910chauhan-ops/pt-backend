<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

use Illuminate\Http\UploadedFile;
use App\Helpers\ConstantHelper;
use App\Validators\ErrorList;

$file = UploadedFile::fake()->image('test.jpg');
$fileWrongExtension = UploadedFile::fake()->image('test.doc');
$fileWrongSize = UploadedFile::fake()->create('image.jpg', 100000);

return [
    'success' => [
        [
            'dataComment' => 'Success upload item image ',
            'request' => [
                "imageFile" => $file,
            ],
            'responseType' => [
                'code' => 'integer',
                'status' => 'string',
                'message' => 'string',
                'result.id' => 'integer',
                'result.url' => 'string',
                'result.resizedUrl' => 'string',
            ]
        ],
    ],
    'validation' => [
        [
            'dataComment' => 'Check upload image with empty fields',
            'request' => [
                "imageFile" => '',
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'imageFile',
                        'message' => 'Image file cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE,
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Check disable item with wrong file extension',
            'request' => [
                "imageFile" => $fileWrongExtension,
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' =>'imageFile',
                        'message' => 'Only files with these extensions are allowed: jpeg, jpg, pjpeg, png, webp.',
                        'code'=> ErrorList::FILE_WRONG_MIME_TYPE,
                    ],
                ]
            ]
        ],
        [
            'dataComment' => 'Check disable item with wrong file size',
            'request' => [
                "imageFile" => $fileWrongSize,
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' =>'imageFile',
                        'message' => 'The file "image.jpg" is too big. Its size cannot exceed 5 mb.',
                        'code'=> ErrorList::FILE_TOO_BIG,
                    ],
                ]
            ]
        ],
    ]
];
