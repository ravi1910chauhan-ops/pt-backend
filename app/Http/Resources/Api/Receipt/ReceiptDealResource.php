<?php

namespace App\Http\Resources\Api\Receipt;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReceiptDealResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => (int) $this->deal_id,
            'title' => (string) $this->title,
            'image' => (string) $this->image,
            'cost' => (double) $this->cost,
            'commission' => (double) $this->commission,
            'createdAt' => $this->created_at ? $this->created_at->timestamp : null,
            'updatedAt' => $this->updated_at ? $this->updated_at->timestamp : null,
        ];
    }
}
