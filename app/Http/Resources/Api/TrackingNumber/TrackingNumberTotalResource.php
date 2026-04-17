<?php

namespace App\Http\Resources\Api\TrackingNumber;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TrackingNumberTotalResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'records' => $this->count(),
            'totalAmount' => round((double)$this->sum('order_amount'), 2),
        ];
    }
}
