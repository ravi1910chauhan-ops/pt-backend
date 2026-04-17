<?php
namespace App\Http\Resources\Api\ReturnTask;

use App\Http\Resources\Api\TrackingNumber\TrackingNumberResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReturnTaskShortResource extends JsonResource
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
            'receiptId' => (int)$this->receipt_id,
            'trackingNumber' => $this->trackingNumber ?
                new TrackingNumberResource($this->trackingNumber) : [],
            'ticketId' => $this->ticket_id ? (int)$this->ticket_id : null,
            'warehouse' => $this->warehouse ? [
                'id' => (int)$this->warehouse_id,
                'warehouseId' => $this->warehouse->warehouse_id,
            ] : [],
            'status' => (int)$this->status,
            'notes' => $this->notes,
            'createdAt' => $this->created_at->timestamp ?? null,
            'updatedAt' => $this->updated_at->timestamp ?? null,
        ];
    }
}
