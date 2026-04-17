<?php

namespace Tests\Unit\requests;
;

use App\Http\Requests\Api\Image\ImageCreate;
use Tests\TestCase;

class ImageCreateTest extends TestCase
{
    public function testRules()
    {
        $result = (new ImageCreate())->rules();

        $this->assertIsArray($result);
    }
}
