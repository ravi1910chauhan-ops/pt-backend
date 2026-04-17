<?php
namespace App\Http\Resources\Api\CreditCharge;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CreditChargeResource extends JsonResource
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
            'buyer' => [
                'id' => (int)$this->buyer->id,
                'uid' => (int)$this->buyer->uid,
                'firstName' => $this->buyer->profile ? $this->buyer->profile->first_name : null,
                'lastName' => $this->buyer->profile ? $this->buyer->profile->last_name : null,
                'email' => $this->buyer->email,
                'wholesaler' => $this->buyer->profile ? (bool)$this->buyer->profile->wholesaler : false,
            ],
            'type' => (int)$this->type,
            'amount' => (double)abs($this->amount),
            'notes' => $this->notes,
            'createdBy' => [
                'uid' => $this->createdUser  ? (int)$this->createdUser->uid : null,
                'firstName' => $this->createdUser && $this->createdUser->profile ?
                $this->createdUser->profile->first_name : null,
                'lastName' => $this->createdUser && $this->createdUser->profile ?
                $this->createdUser->profile->last_name : null,
                'email' => $this->createdUser ? $this->createdUser->email : null,
            ],
            'createdAt' => $this->created_at->timestamp,
            'updatedAt' => $this->updated_at->timestamp,
        ];
    }
}
