<?php
namespace App\Http\Resources\Api\Csv\TrackingNumber;

use App\Http\Resources\Traits\ExportTrait;
use App\Services\Geo\GeoService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TrackingNumberExportResource extends JsonResource
{
    use ExportTrait;

    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     * @return array
     */
    public function toArray($request): array
    {
        $geoService = new GeoService();

        $response = [
            'ID' => $this->id,
            'Tracking number' => $this->tracking_number,
            'Received' => $this->received,
            'Verified' => $this->verified,
            'Errors' => $this->errors,
            'Reward' => $this->reward,
            'Rejected' => $this->rejected,
            'Notes' => $this->notes,
            'Otp' => $this->otp,
            'Buyer' => $this->buyer ? (int)$this->buyer->uid : null,
            'Order number' => $this->order_number,
            'Order amount' => $this->order_amount,
            'Created' => date('m/d/Y h:i A', $geoService->getUserTimestamp($this->created_at->timestamp)),
        ];

        return $response;
    }
}
