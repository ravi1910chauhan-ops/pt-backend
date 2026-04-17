<?php

namespace App\Http\Resources\Api\Csv\Sellercloud;

use App\Http\Resources\Traits\ExportTrait;
use App\Models\Synchronize\SynchronizeLog;
use App\Services\Geo\GeoService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SynchronizeLogExportResource extends JsonResource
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

        /** @var SynchronizeLog $this */
        return [
            'Sync Id' => (int)$this->entity_id,
            'Entity' => $this->getEntityTypeName($this->entity_type),
            'Method' => $this->getMethodName($this->method),
            'Status' => $this->getStatusName($this->status),
            'Message' => $this->getInfo(),
            'Date' => date('m/d/Y h:i A', $geoService->getUserTimestamp($this->created_at->timestamp)),
        ];
    }

    private function getInfo(): string
    {
        $message = '';
        $info = json_decode($this->info, true);

        if (!empty($info['warnings'])) {
            $message .= "Warnings:\n";
            foreach ($info['warnings'] as $item) {
                $message .= " - $item\n\n";
            }
        }

        if (!empty($info['errors'])) {
            $message .= "Errors:\n";
            foreach ($info['errors'] as $item) {
                $message .= " - $item\n\n";
            }
        }

        return $message;
    }
}
