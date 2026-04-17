<?php

namespace App\Http\Controllers\Api\Image;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Image\ImageCreate;
use App\Http\Resources\Api\Image\ImageResource;
use App\Services\Image\CreateImageService;

class ImageController extends Controller
{
    /**
     * @param ImageCreate $imageCreate
     * @param CreateImageService $createImageService
     * @return ImageResource
     */
    public function create(ImageCreate $imageCreate, CreateImageService $createImageService): ImageResource
    {
        return new ImageResource($createImageService->create($imageCreate->all()));
    }
}
