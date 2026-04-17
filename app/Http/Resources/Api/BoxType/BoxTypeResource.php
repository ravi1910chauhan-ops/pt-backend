<?php

namespace App\Http\Resources\Api\BoxType;

use App\Models\BoxType\BoxType;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BoxTypeResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     * @param Request $request
     */
    public function toArray($request): array
    {
        /** @var BoxType $this */
        return [
            'id' => (int)$this->id,
            'name' => $this->name,
            'length' => (double)$this->length,
            'width' => (double)$this->width,
            'height' => (double)$this->height,
            'createdAt' => $this->created_at->timestamp,
            'updatedAt' => $this->updated_at->timestamp,
        ];
    }
}
