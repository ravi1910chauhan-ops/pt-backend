<?php
namespace App\Http\Resources\Api\Invoice;

use App\Http\Resources\Api\TrackingNumber\InvoiceTrackingNumberResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InvoiceResource extends JsonResource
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
                'id' => $this->buyer ? (int)$this->buyer->id : null,
                'uid' => $this->buyer ? (int)$this->buyer->uid : null,
                'firstName' => $this->buyer && $this->buyer->profile ? $this->buyer->profile->first_name : null,
                'lastName' => $this->buyer && $this->buyer->profile ? $this->buyer->profile->last_name : null,
                'email' => $this->buyer->email,
            ],
            'status' => (int)$this->status,
            'warehouse' => [
                'id' => (int)$this->warehouse_id,
                'warehouseId' => $this->warehouse->warehouse_id,
            ],
            'trackingNumbers' => InvoiceTrackingNumberResource::collection($this->trackingNumbers),
            'items' => InvoiceItemResource::collection($this->items),
            'total' => (double)$this->getTotalPrice(),
            'itemsCount' => (int)$this->getItemsCount(),
            'itemsQuantity' => (int)$this->getItemsQuantity(),
            'dueDate' => (int)$this->due_date,
            'notes' => $this->notes,
            'createdBy' => [
                'uid' => $this->createdUser ? (int)$this->createdUser->uid : null,
                'firstName' => $this->createdUser && $this->createdUser->profile ?
                    $this->createdUser->profile->first_name : null,
                'lastName' => $this->createdUser && $this->createdUser->profile ?
                    $this->createdUser->profile->last_name : null,
                'email' => $this->createdUser ? $this->createdUser->email : null,
            ],
            'sellercloudNumber' => $this->sync_id,
            'createdAt' => $this->created_at->timestamp,
            'updatedAt' => $this->updated_at->timestamp,
            'filter_has_serials' => (bool)$this->filter_has_serials,
        ];
    }
}
