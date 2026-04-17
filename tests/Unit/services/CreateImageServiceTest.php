<?php

/**
 * Copyright © 2020 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Services\Image;

use App\Models\Image\ImageRelation;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

/**
 * Class CreateImageServiceTest
 * @package App\Services\Image
 */
class CreateImageServiceTest extends TestCase
{
    public function testUpdate()
    {
        $data = [
            'imageFile' => UploadedFile::fake()->image('test.jpg'),
            'model' => ImageRelation::MODEL_ITEM,
        ];
        $service = new CreateImageService(new ImageService());

        $result = $service->create($data);

        $this->assertNotNull($result);
    }
}
