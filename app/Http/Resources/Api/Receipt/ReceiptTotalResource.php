<?php

namespace App\Http\Resources\Api\Receipt;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReceiptTotalResource extends JsonResource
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
            'records' => (int)$this->count(),
            'totalAmount' => (double)$this->sum('total_cost'),
            'totalItemsReceivedQuantity' => (int)$this->sum('items_received_qty'),
        ];
    }
}
