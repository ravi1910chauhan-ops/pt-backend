<?php
namespace App\Http\Resources\Api\RmaTracking;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RmaTrackingResource extends JsonResource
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
            'returnTaskId' => (int)$this->return_task_id,
            'trackingNumber' => $this->tracking_number,
            'notes' => $this->notes,
            'items' => RmaItemResource::collection($this->rmaItems),
            'createdAt' => $this->created_at->timestamp,
            'updatedAt' => $this->updated_at->timestamp,
        ];
    }
}
