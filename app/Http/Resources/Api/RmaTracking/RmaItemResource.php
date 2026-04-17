<?php
namespace App\Http\Resources\Api\RmaTracking;

use App\Http\Resources\Api\ReturnTask\ReturnTaskItemResource;
use App\Http\Resources\Api\ReturnTask\ReturnTaskSerialResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Api\Item\ItemResource;

class RmaItemResource extends JsonResource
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
            'id' => (int)$this->return_item_id,
            'rmaTrackingId' => (int)$this->rma_tracking_id,
            'item' => new ReturnTaskItemResource($this->returnItem),
            'quantity' => (int)$this->quantity,
            'serial' => new ReturnTaskSerialResource($this->returnSerial),
            'createdAt' => $this->created_at->timestamp,
            'updatedAt' => $this->updated_at->timestamp,
        ];
    }
}
