<?php
namespace App\Http\Resources\Api\ReturnTask;

use App\Http\Resources\Api\RmaTracking\RmaTrackingResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReturnTaskResource extends JsonResource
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
            'trackingNumbers' => ReturnTaskTrackingNumberResource::collection($this->trackingNumbers),
            'ticketId' => $this->ticket_id ? (int)$this->ticket_id : null,
            'warehouse' => $this->warehouse ? [
                'id' => (int)$this->warehouse_id,
                'warehouseId' => $this->warehouse->warehouse_id,
            ] : [],
            'status' => (int)$this->status,
            'notes' => $this->notes,
            'receiptBuyer' => [
                'id' => $this->receipt && $this->receipt->buyer ?
                (int)$this->receipt->buyer->id : null,
                'uid' => $this->receipt && $this->receipt->buyer ?
                (int)$this->receipt->buyer->uid : null,
                'firstName' => $this->receipt && $this->receipt->buyer
                    ? $this->receipt->buyer->profile->first_name : null,
                'lastName' => $this->receipt && $this->receipt->buyer
                    ? $this->receipt->buyer->profile->last_name : null,
                'email' => $this->receipt && $this->receipt->buyer ?
                $this->receipt->buyer->email : null,
            ],
            'ticketBuyer' => [
                'id' => $this->ticket && $this->ticket->buyer ?
                (int)$this->ticket->buyer->id : null,
                'uid' => $this->ticket && $this->ticket->buyer ?
                (int)$this->ticket->buyer->uid : null,
                'firstName' => $this->ticket && $this->ticket->buyer ?
                $this->ticket->buyer->profile->first_name : null,
                'lastName' => $this->ticket && $this->ticket->buyer ?
                $this->ticket->buyer->profile->last_name : null,
                'email' => $this->ticket && $this->ticket->buyer ?
                $this->ticket->buyer->email : null,
            ],
            'createdBy' => [
                'id' => $this->createdUser && $this->createdUser->profile ?
                (int)$this->createdUser->id : null,
                'uid' => $this->createdUser && $this->createdUser->profile ?
                (int)$this->createdUser->uid : null,
                'firstName' => $this->createdUser && $this->createdUser->profile ?
                $this->createdUser->profile->first_name : null,
                'lastName' => $this->createdUser && $this->createdUser->profile ?
                $this->createdUser->profile->last_name : null,
                'email' => $this->createdUser && $this->createdUser->profile ?
                $this->createdUser->email : null,
            ],
            'items' => ReturnTaskItemResource::collection($this->items),
            'rmaTrackingNumbers' => RmaTrackingResource::collection($this->rmaTrackings),
            'itemsQuantity' => (int)$this->getItemsQuantity(),
            'createdAt' => $this->created_at->timestamp ?? null,
            'updatedAt' => $this->updated_at->timestamp ?? null,
        ];
    }
}
