<?php
namespace App\Http\Resources\Api\Ticket;

use App\Http\Resources\Api\File\FileRelationResource;
use App\Http\Resources\Api\File\FileResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TicketHistoryResource extends JsonResource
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
            'id' => $this->id,
            'message' => $this->message,
            'createdBy' => [
                'id' => (int)$this->createdUser->id,
                'uid' => (int)$this->createdUser->uid,
                'firstName' => $this->createdUser->profile ? $this->createdUser->profile->first_name : null,
                'lastName' => $this->createdUser->profile ? $this->createdUser->profile->last_name : null,
                'roleId' => (int)$this->createdUser->role_id,
            ],
            'files' => FileResource::collection($this->files),
            'createdAt' => $this->created_at->timestamp,
            'updatedAt' => $this->updated_at->timestamp,
        ];
    }
}
