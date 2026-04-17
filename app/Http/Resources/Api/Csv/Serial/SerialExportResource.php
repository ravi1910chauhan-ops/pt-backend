<?php
namespace App\Http\Resources\Api\Csv\Serial;

use App\Http\Resources\Traits\ExportTrait;
use App\Services\Geo\GeoService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SerialExportResource extends JsonResource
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
        if ($this->serialModel->user && $this->serialModel->user->profile) {
            $name = ', ' . $this->serialModel->user->profile->first_name . ' ' .
                $this->serialModel->user->profile->last_name;
        }

        $response = [
            'ID' => $this->id,
            'Serial' => $this->serialModel->serial,
            'SKU'  => $this->serialModel ? $this->serialModel->item->sku : null,
            'Receipt Id'  => !is_null($this->receipt_id) ? (int)$this->receipt_id : null,
            'Invoice Id'  => !is_null($this->invoice_id) ? (int)$this->invoice_id : null,
            'Buyer Id' => $this->receipt && $this->receipt->buyer ?
                (int)$this->receipt->buyer->uid : 0,
            'Created by' => $this->serialModel && $this->serialModel->user ?
                (int)$this->serialModel->user->uid . $name : null,
            'Created' => date('m/d/Y h:i A', $geoService->getUserTimestamp($this->created_at->timestamp)),
        ];

        return $response;
    }
}
