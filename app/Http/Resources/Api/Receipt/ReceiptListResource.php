<?php
namespace App\Http\Resources\Api\Receipt;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReceiptListResource extends JsonResource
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
            'receiptType' => (int)$this->receipt_type,
            'isPartiallyReceived' => $this->isPartiallyReceived(),
            'status' => (int)$this->status,
            'manualStatus' => (bool)$this->manual_status,
            'total' => (double)$this->total_cost,
            'itemsCount' => (int)$this->items_count,
            'itemsQuantity' => (int)$this->items_quantity,
            'itemsReceivedQuantity' => (int)$this->items_received_qty,
            'warehouse' => [
                'id' => (int)$this->warehouse_id,
                'warehouseId' => $this->warehouse->warehouse_id,
            ],
            'deliveryMethod' => (int)$this->delivery_method,
            'trackingNumbers' => ReceiptListTrackingNumberResource::collection($this->trackingNumbers),
            'buyer' => [
                'id' => $this->buyer ? (int)$this->buyer->id : null,
                'uid' => $this->buyer ? (int)$this->buyer->uid : null,
                'firstName' => $this->buyer && $this->buyer->profile ? $this->buyer->profile->first_name : null,
                'lastName' => $this->buyer && $this->buyer->profile ? $this->buyer->profile->last_name : null,
                'email' => $this->buyer ? $this->buyer->email : null,
            ],
            // 'createdBy' => [
            //     'id' => (int)$this->createdUser->id,
            //     'uid' => (int)$this->createdUser->uid,
            //     'firstName' => $this->createdUser->profile->first_name,
            //     'lastName' => $this->createdUser->profile->last_name,
            //     'email' => $this->createdUser->email,
            // ],
            'createdBy' => $this->createdUser ? [
                'id' => (int)$this->createdUser->id,
                'uid' => (int)$this->createdUser->uid,
                'firstName' => $this->createdUser->profile ? $this->createdUser->profile->first_name : null,
                'lastName' => $this->createdUser->profile ? $this->createdUser->profile->last_name : null,
                'email' => $this->createdUser->email,
            ] : null,
            'returnTask' => $this->returnTask ? [
                'id' => $this->returnTask->id
            ] : null,
            'notes' => (string)$this->notes,
            'void' => (bool)$this->void,
            'active' => (bool)$this->active,
            'wpo' => (bool)$this->wpo,
            'createdAt' => $this->created_at->timestamp,
            'updatedAt' => $this->updated_at->timestamp,
            'filter_has_serials' => (bool)$this->filter_has_serials,
        ];
    }
}
