<?php
namespace App\Http\Resources\Api\Csv\CreditCharge;

use App\Http\Resources\Traits\ExportTrait;
use App\Services\Geo\GeoService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\CreditCharge\CreditCharge;

class CreditChargeExportResource extends JsonResource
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
        $name = '';
        $geoService = new GeoService();
        if ($this->createdUser && $this->createdUser->profile) {
            $name = ', ' . $this->createdUser->profile->first_name . ' ' .
                $this->createdUser->profile->last_name;
        }
        
        $response = [
            'ID' => $this->id,
            'Type' => $this->type == CreditCharge::TYPE_CREDIT ? 'Credit' : 'Charge',
            'Amount' => $this->amount,
            'Buyer' => $this->buyer ? (int)$this->buyer->uid : null,
            'Created by' => $this->createdUser ? (int)$this->createdUser->uid . $name : null,
            'Notes' => $this->notes,
            'Created' => date('m/d/Y h:i A', $geoService->getUserTimestamp($this->created_at->timestamp)),
        ];

        return $response;
    }
}
