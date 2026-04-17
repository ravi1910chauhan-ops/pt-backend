<?php
namespace App\Http\Resources\Api\Serial;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SerialResource extends JsonResource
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
            'id'    => $this->id,
            'serial'    => $this->serialModel ? $this->serialModel->serial : null,
            'serialId'    => $this->serialModel ? (int)$this->serialModel->id : null,
            'sku'  => $this->serialModel ? $this->serialModel->item->sku : null,
            'receiptId'  => !is_null($this->receipt_id) ? (int)$this->receipt_id : null,
            'invoiceId'  => !is_null($this->invoice_id) ? (int)$this->invoice_id : null,
            'buyer' => [
                'id' => $this->receipt && $this->receipt->buyer ?
                    (int)$this->receipt->buyer->id : null,
                'uid' => $this->receipt && $this->receipt->buyer ?
                    (int)$this->receipt->buyer->uid : null,
                'firstName' => $this->receipt && $this->receipt->buyer
                    ? $this->receipt->buyer->profile->first_name : null,
                'lastName' => $this->receipt && $this->receipt->buyer
                    ? $this->receipt->buyer->profile->last_name : null,
                'email' => $this->receipt && $this->receipt->buyer
                    ? $this->receipt->buyer->email : null,
            ],
            'createdAt'  => $this->created_at->timestamp,
            'updatedAt'  => $this->updated_at->timestamp,
            'createdBy' => [
                'uid' => $this->serialModel && $this->serialModel->user ?
                (int)$this->serialModel->user->uid : null,
                'firstName' => $this->serialModel && $this->serialModel->user ?
                $this->serialModel->user->profile->first_name : null,
                'lastName' => $this->serialModel && $this->serialModel->user ?
                $this->serialModel->user->profile->last_name : null,
                'email' => $this->serialModel && $this->serialModel->user ?
                $this->serialModel->user->email : null,
            ],
            'itemId' => $this->item_id,
        ];
    }
}
