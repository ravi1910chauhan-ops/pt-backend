<?php

namespace App\Http\Resources\Api\Receipt;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReceiptListTrackingNumberResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     * @return array
     */
    public function toArray($request): array
    {
        $response = [
            'id' => $this->id,
            'trackingNumber' => $this->tracking_number,
        ];
        return $response;
    }
}
