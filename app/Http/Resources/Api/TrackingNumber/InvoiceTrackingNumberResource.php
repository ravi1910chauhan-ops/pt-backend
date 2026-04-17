<?php
namespace App\Http\Resources\Api\TrackingNumber;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InvoiceTrackingNumberResource extends JsonResource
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
            'invoiceId' => $this->invoice_id,
            'shippingDate' => $this->shipping_date,
            'receivedDate' => $this->received_date,
            'deliveredDate' => $this->delivered_date,
            'createdAt' => $this->created_at->timestamp,
            'updatedAt' => $this->updated_at->timestamp,
        ];
    }
}
