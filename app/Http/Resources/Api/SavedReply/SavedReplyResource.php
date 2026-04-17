<?php
namespace App\Http\Resources\Api\SavedReply;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SavedReplyResource extends JsonResource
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
            'id' => (int)$this->id,
            'name' => $this->name,
            'message' => $this->message,
            'createdAt' => $this->created_at->timestamp,
            'updatedAt' => $this->updated_at->timestamp,
        ];
    }
}
