<?php

namespace App\Http\Resources\Api\Image;

use App\Models\Image\ImageRelation;
use App\Services\Image\ImageService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ImageResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     * @return array
     */
    public function toArray($request): array
    {
        $model = $this->resource;

        if ($this->resource instanceof ImageRelation) {
            $model = $this->image;
        }

        return [
            'id' => $model->id,
            'url' => ImageService::getLink($model->url),
            'resizedUrl' => $model->child ? ImageService::getLink($model->child->url) : '',
        ];
    }
}
