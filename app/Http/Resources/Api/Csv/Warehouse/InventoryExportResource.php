<?php
namespace App\Http\Resources\Api\Csv\Warehouse;

use App\Http\Resources\Traits\ExportTrait;
use App\Services\Image\ImageService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InventoryExportResource extends JsonResource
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
        return [
            'ID' => (int)$this->id,
            'SKU' => $this->sku,
            'Status' => $this->resource->getStatusName(),
            'UPC' => $this->upc,
            'Inventory' => (int)$this->inventory,
            'Cost' => (double)$this->cost,
            'Commission' => (double)$this->commission,
            'Title' => $this->title,
            'Model' => $this->model,
            'Images' => $this->imageRelation ? ImageService::getLink($this->imageRelation->image->url) : null,
        ];
    }
}
