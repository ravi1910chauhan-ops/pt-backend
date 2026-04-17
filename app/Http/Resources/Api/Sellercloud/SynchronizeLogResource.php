<?php

namespace App\Http\Resources\Api\Sellercloud;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SynchronizeLogResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     * @return array
     */
    public function toArray($request): array
    {
        $decodedInfo = json_decode($this->info);
        return [
            'id' => $this->id,
            'entityId' => (int)$this->entity_id,
            'status' => (int)$this->status,
            'entityType' => (int)$this->entity_type,
            'method' => (int)$this->method,
            'info' => $decodedInfo ?: null,
            'createdAt' => $this->created_at->timestamp,
            'updatedAt' => $this->updated_at->timestamp,
        ];
    }
}
