<?php
namespace App\Http\Resources\Api\Csv\Item;

use App\Http\Resources\Traits\ExportTrait;
use App\Models\Item\Item;
use App\Services\Geo\GeoService;
use App\Services\Image\ImageService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ItemCsvResource extends JsonResource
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
        /** @var Item $this */
        $geoService = new GeoService();

        $boxDimensions = $this->boxType ?
            $this->boxType->length.' - '.$this->boxType->width.' - '. $this->boxType->height : '';

        return [
            'SKU' => $this->sku,
            'Status' => $this->resource->getStatusName(),
            'UPC' => $this->upc,
            'Cost' => (double)$this->cost,
            'Commission' => (double)$this->commission,
            'Calc cost' => (double)$this->calculated_cost,
            'Inventory' => (int)$this->inventory,
            'Title' => $this->title,
            'ASIN' => $this->asin,
            'Model' => $this->model,
            'Images' => $this->imageRelation ? ImageService::getLink($this->imageRelation->image->url) : null,
            'Receive By Date' => $this->receive_by_date ?
                date('m/d/Y', $geoService->getUserTimestamp($this->receive_by_date)) : null,
            'Serial required' =>  $this->serial_required?1:0,
            'Sellercloud Serial Required' => $this->sellercloud_serial_required?1:0,
            'Required serial length' => $this->required_serial_length ? intval($this->required_serial_length) : '' ,
            'Weight' => $this->weight ? (double)$this->weight : '',
            'Dimensions' => $this->dimension ? $this->dimension : '',
            'Box type' => $this->boxType ? $this->boxType->name : '',
            'Box dimensions' => $boxDimensions ,
            'Box q-ty' => $this->box_quantity ? (int) $this->box_quantity : '' ,
            'Box weight' => $this->box_weight ? (double)$this->box_weight : '' ,
        ];
    }
}
