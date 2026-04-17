<?php
namespace App\Http\Resources\Api\Ticket;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TicketTypeRelationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     * @return array
     */
    public function toArray($request): ?array
    {
        return $this->type ? [
            'id' => (int)$this->type->id,
            'title' => $this->type->title,
            'isUsed' => (bool)$this->type->is_used,
            'createdAt' => $this->type->created_at->timestamp,
            'updatedAt' => $this->type->updated_at->timestamp,
        ] : [];
    }
}
