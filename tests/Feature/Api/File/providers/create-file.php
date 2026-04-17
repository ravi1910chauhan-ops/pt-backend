<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

use Illuminate\Http\UploadedFile;
use App\Helpers\ConstantHelper;
use App\Validators\ErrorList;

$responseType = [
    'code' => 'integer',
    'status' => 'string',
    'message' => 'string',
    'result.id' => 'integer',
    'result.url' => 'string',
    'result.urlModified' => 'string|null',
    'result.filename' => 'string',
    'result.filesize' => 'integer',
    'result.filesizeModified' => 'integer',
];

return [
    'success' => [
        [
            'dataComment' => 'Success upload .jpg file',
            'request' => [
                "file" => UploadedFile::fake()->image('test.jpg'),
            ],
            'responseType' => $responseType
        ],
        [
            'dataComment' => 'Success upload .jpeg file',
            'request' => [
                "file" => UploadedFile::fake()->image('test.jpeg'),
            ],
            'responseType' => $responseType
        ],
        [
            'dataComment' => 'Success upload .png file',
            'request' => [
                "file" => UploadedFile::fake()->image('test.png'),
            ],
            'responseType' => $responseType
        ],
        [
            'dataComment' => 'Success upload .webp file',
            'request' => [
                "file" => UploadedFile::fake()->create('test.webp'),
            ],
            'responseType' => $responseType
        ],
        [
            'dataComment' => 'Success upload .pdf file',
            'request' => [
                "file" => UploadedFile::fake()->create('test.pdf'),
            ],
            'responseType' => $responseType
        ],
        [
            'dataComment' => 'Success upload .csv file',
            'request' => [
                "file" => UploadedFile::fake()->create('test.csv'),
            ],
            'responseType' => $responseType
        ],
        [
            'dataComment' => 'Success upload .xls file',
            'request' => [
                "file" => UploadedFile::fake()->create('test.xls'),
            ],
            'responseType' => $responseType
        ],
        [
            'dataComment' => 'Success upload .xlsx file',
            'request' => [
                "file" => UploadedFile::fake()->create('test.xlsx'),
            ],
            'responseType' => $responseType
        ],
        [
            'dataComment' => 'Success upload .gif file',
            'request' => [
                "file" => UploadedFile::fake()->create('test.gif'),
            ],
            'responseType' => $responseType
        ],
        [
            'dataComment' => 'Success upload .xml file',
            'request' => [
                "file" => UploadedFile::fake()->create('test.xml'),
            ],
            'responseType' => $responseType
        ],
        [
            'dataComment' => 'Success upload .doc file',
            'request' => [
                "file" => UploadedFile::fake()->create('test.doc'),
            ],
            'responseType' => $responseType
        ],
        [
            'dataComment' => 'Success upload .docx file',
            'request' => [
                "file" => UploadedFile::fake()->create('test.docx'),
            ],
            'responseType' => $responseType
        ],
        [
            'dataComment' => 'Success upload .txt file',
            'request' => [
                "file" => UploadedFile::fake()->create('test.txt'),
            ],
            'responseType' => $responseType
        ],
        [
            'dataComment' => 'Success upload .rtf file',
            'request' => [
                "file" => UploadedFile::fake()->create('test.rtf'),
            ],
            'responseType' => $responseType
        ],
        [
            'dataComment' => 'Success upload .log file',
            'request' => [
                "file" => UploadedFile::fake()->create('test.log'),
            ],
            'responseType' => $responseType
        ],
        [
            'dataComment' => 'Success upload .odt file',
            'request' => [
                "file" => UploadedFile::fake()->create('test.odt'),
            ],
            'responseType' => $responseType
        ],
        [
            'dataComment' => 'Success upload .md file',
            'request' => [
                "file" => UploadedFile::fake()->create('test.md'),
            ],
            'responseType' => $responseType
        ]
    ],
    'validation' => [
        [
            'dataComment' => 'Check upload with empty fields',
            'request' => [
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'file',
                        'message' => 'File cannot be blank.',
                        'code' => ErrorList::REQUIRED_VALUE
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Check upload with incorrect type',
            'request' => [
                "file" => UploadedFile::fake()->create('test.mp4')
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'file',
                        'message' => '* test.mp4 * Only files with these extensions are allowed: jpg, jpeg, png, webp, gif, pdf, csv, xls, xlsx, xml, doc, docx, txt, rtf, log, odt, md.',
                        'code' => ErrorList::FILE_WRONG_MIME_TYPE
                    ]
                ]
            ]
        ],
        [
            'dataComment' => 'Check upload tooBig file',
            'request' => [
                "file" => UploadedFile::fake()->create('test.jpg', 26000)
            ],
            'response' => [
                'code' => 422,
                'message' => ConstantHelper::MESSAGE_GIVEN_DATA_INVALID,
                'result' => [
                    [
                        'field' => 'file',
                        'message' => '* test.jpg * The file must not be greater than 25000 kilobytes.',
                        'code' => ErrorList::FILE_TOO_BIG
                    ]
                ]
            ]
        ],
    ]
];
