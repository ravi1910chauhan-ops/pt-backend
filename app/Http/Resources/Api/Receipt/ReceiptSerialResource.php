<?php
namespace App\Http\Resources\Api\Receipt;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReceiptSerialResource extends JsonResource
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
            'receiptId'  => !is_null($this->receipt_id) ? (int)$this->receipt_id : null,
            'invoiceId'  => !is_null($this->invoice_id) ? (int)$this->invoice_id : null,
            'createdAt'  => $this->created_at->timestamp,
            'updatedAt'  => $this->updated_at->timestamp,
            'itemId' => $this->serialModel ? $this->serialModel->item_id: null,
        ];
    }
}
