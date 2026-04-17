<?php
namespace App\Http\Resources\Api\Ticket;

use App\Http\Resources\Api\File\FileResource;
use App\Models\Ticket\Ticket;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Api\ReturnTask\ReturnTaskShortResource;

class TicketResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     * @return array
     */
    public function toArray($request): array
    {
        /** @var Ticket $this */
        return [
            'id' => $this->id,
            'buyer' => [
                'id' => (int)$this->buyer->id,
                'uid' => (int)$this->buyer->uid,
                'firstName' => $this->buyer->profile ? $this->buyer->profile->first_name : null,
                'lastName' => $this->buyer->profile ? $this->buyer->profile->last_name : null,
                'address' => $this->buyer->profile ? $this->buyer->profile->address : null,
                'address2' => $this->buyer->profile ? $this->buyer->profile->address2 : null,
                'apt' => $this->buyer->profile ? $this->buyer->profile->apt : null,
                'city' => $this->buyer->profile ? $this->buyer->profile->city : null,
                'state' => $this->buyer->profile ? $this->buyer->profile->state : null,
                'country' => $this->buyer->profile ? $this->buyer->profile->country : null,
                'zip' => $this->buyer->profile ? (string)$this->buyer->profile->zip : null,
                'cellPhone' => $this->buyer->profile ? $this->buyer->profile->cell_phone : null,
                'email' => $this->buyer->email,
                'wholesaler' => $this->buyer->profile ? (bool)$this->buyer->profile->wholesaler : false,
            ],
            'employee' => [
                'id' => $this->employee ? (int)$this->employee->id : null,
                'uid' => $this->employee ? (int)$this->employee->uid : null,
                'firstName' => $this->employee && $this->employee->profile
                    ? $this->employee->profile->first_name : null,
                'lastName' => $this->employee && $this->employee->profile ? $this->employee->profile->last_name : null,
            ],
            'lastMessage' => $this->last_message_role == Ticket::LAST_MESSAGE_EMPLOYEE ? 'employee' : 'buyer',
            'types' => TicketTypeRelationResource::collection($this->types),
            'title' => $this->title,
            'description' => $this->description,
            'priority' => (int)$this->priority,
            'status' => (int)$this->status,
            'createdByAdmin' => $this->createdUser ?
                ((bool)$this->createdUser->isAdmin() || (bool)$this->createdUser->isManager()) : false,
            'createdBy' => [
                'id' => $this->createdUser ? (int)$this->createdUser->id : null,
                'uid' => $this->createdUser ? (int)$this->createdUser->uid : null,
                'roleId' => $this->createdUser ? (int)$this->createdUser->role_id : null,
                'firstName' => $this->createdUser && $this->createdUser->profile ?
                $this->createdUser->profile->first_name : null,
                'lastName' => $this->createdUser && $this->createdUser->profile ?
                $this->createdUser->profile->last_name : null,
                'email' => $this->createdUser ? $this->createdUser->email : null,
            ],
            'files' => FileResource::collection($this->files),
            'returnTask' => new ReturnTaskShortResource($this->returnTask),
            'canBeDeleted' => (bool)$this->canBeDeleted(),
            'createdAt' => $this->created_at->timestamp,
            'updatedAt' => $this->updated_at->timestamp,
        ];
    }
}
