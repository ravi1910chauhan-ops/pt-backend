<?php
namespace App\Http\Resources\Api\Csv\Inventory;

use App\Http\Resources\Traits\ExportTrait;
use App\Services\Geo\GeoService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InventoryAdjustmentExportResource extends JsonResource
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
        if ($this->user && $this->user->profile) {
            $name = ', ' . $this->user->profile->first_name . ' ' .
                $this->user->profile->last_name;
        }

        $response = [
            'ID' => $this->id,
            'SKU' => $this->sku,
            'Upc' => $this->item->upc,
            'Q-ty' => $this->quantity,
            'Cost' => $this->cost,
            'Total Cost' => $this->total_cost,
            'Title' => $this->item->title,
            'Warehouse' => $this->warehouse->warehouse_id,
            'Note' => $this->notes,
            'Created by' => $this->user ? (int)$this->user->uid . $name : null,
            'Created' => date('m/d/Y h:i A', $geoService->getUserTimestamp($this->created_at->timestamp)),
        ];

        return $response;
    }
}
