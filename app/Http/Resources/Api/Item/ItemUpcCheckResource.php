<?php
namespace App\Http\Resources\Api\Item;

use App\Http\Resources\Api\Image\ImageResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ItemUpcCheckResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     * @return array
     */
    public function toArray($request): array
    {
        return [
            'upc' => $this->resource['upc'] ?? null,
            'title' => $this->resource['title'] ?? null,
            'sku' => $this->resource['sku'] ?? null,
            'description' => $this->resource['description'] ?? null,
            'brand' => $this->resource['brand'] ?? null,
            'model' => $this->resource['model'] ?? null,
            'color' => $this->resource['color'] ?? null,
            'size' => $this->resource['size'] ?? null,
            'dimensions' => $this->resource['dimensions'] ?? null,
            'weight' => $this->resource['weight'] ?? null,
            'category' => $this->resource['category'] ?? null,
            'elid' => $this->resource['elid'] ?? null,
            'images' => isset($this->resource['image']) ? new ImageResource($this->resource['image']) : null,
        ];
    }
}
