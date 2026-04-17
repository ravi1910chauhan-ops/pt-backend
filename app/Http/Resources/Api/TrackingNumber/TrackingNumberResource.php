<?php
namespace App\Http\Resources\Api\TrackingNumber;

use App\Models\Receipt\Receipt;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TrackingNumberResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     * @return array
     */
    public function toArray($request): array
    {
        $profile = $this->user ? $this->user->profile : null;
        $buyerProfile = $this->buyer ? $this->buyer->profile : null;
        $isVerified = $this->receipt && $this->receipt->status == Receipt::STATUS_VERIFIED;
        $isReceived = $this->receipt && $this->receipt->receipt_type == Receipt::RECEIPT_TYPE_RECEIVING;

        $response = [
            'id' => $this->id,
            'trackingNumber' => $this->tracking_number,
            'received' => $isReceived,
            'verified' => $isVerified,
            'errors' => (bool)$this->errors,
            'reward' => (bool)$this->reward && $isVerified,
            'rejected' => (bool)$this->rejected,
            'notes' => $this->notes,
            'otp' => $this->otp,
            'receiptId' => !is_null($this->receipt_id) ? (int)$this->receipt_id : null,
            'receiptHasItems' => $this->receipt && $this->receipt->items_count > 0,
            'itemId' => $this->item_id ?? null,
            'courierLogo' => $this->courier ? $this->courier->url : null,
            'createdBy' => null,
            'buyer' => null,
            'createdByBuyer' => (bool)$this->created_by_buyer,
            'orderNumber' => $this->order_number,
            'orderAmount' => $this->order_amount,
            'shippingDate' => $this->shipping_date,
            'receivedDate' => $isReceived ? $this->receipt->created_at->timestamp : null,
            'deliveredDate' => $this->delivered_date,
            'createdAt' => $this->created_at->timestamp,
            'updatedAt' => $this->updated_at->timestamp,
        ];

        if ($profile) {
            $response['createdBy'] = [
                'id' => (int)$this->user->id,
                'uid' => (int)$this->user->uid,
                'firstName' => $profile->first_name,
                'lastName' => $profile->last_name,
                'email' => $this->user->email,
            ];
        }
        if ($buyerProfile) {
            $response['buyer'] = [
                'id' => (int)$this->buyer->id,
                'uid' => (int)$this->buyer->uid,
                'firstName' => $buyerProfile->first_name,
                'lastName' => $buyerProfile->last_name,
                'email' => $this->buyer->email,
            ];
        }

        return $response;
    }
}
