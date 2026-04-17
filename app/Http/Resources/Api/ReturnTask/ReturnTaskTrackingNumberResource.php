<?php
namespace App\Http\Resources\Api\ReturnTask;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReturnTaskTrackingNumberResource extends JsonResource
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
            'trackingNumber' => $this->tracking_number,
            'courierLogo' => $this->courier ? $this->courier->url : null,
        ];
    }
}
