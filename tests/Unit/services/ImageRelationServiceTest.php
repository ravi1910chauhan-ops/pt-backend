<?php

/**
 * Copyright © 2020 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Services\Image;

use App\Models\Image\Image;
use App\Models\Image\ImageRelation;
use App\Models\Item\Item;
use Tests\TestCase;

/**
 * Class ImageRelationServiceTest
 * @package App\Services\Image
 */
class ImageRelationServiceTest extends TestCase
{
    public function testUpdate()
    {
        $service = new ImageRelationService();

        $image = Image::factory()->create();

        $item = Item::factory()->create();

        $result = $service->create(ImageRelation::MODEL_ITEM, $item->id, $image->id);

        $this->assertTrue($result);
    }
}
