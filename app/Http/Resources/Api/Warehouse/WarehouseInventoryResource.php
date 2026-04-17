<?php
namespace App\Http\Resources\Api\Warehouse;

use App\Http\Resources\Api\Image\ImageResource;
use App\Models\Warehouse\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class WarehouseInventoryResource extends JsonResource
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
            'id' => (int)$this->id,
            'sku' => $this->sku,
            'upc' => $this->upc,
            'upcLink' => $this->upc_url,
            'title' => $this->title,
            'cost' => (double)$this->cost,
            'inventory' => (int)($this->inventory),
            'serialRequired' => (bool)$this->serial_required,
            'images' => $this->imageRelation ? new ImageResource($this->imageRelation->image) : null,
            'model' => $this->model,
            'commission' => (double)$this->commission,
            'status' => (int)$this->status,
            'itemId' => (int)$this->id,
        ];
    }
}
