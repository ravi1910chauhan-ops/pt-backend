<?php
namespace App\Http\Resources\Api\Warehouse;

use App\Models\Warehouse\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class WarehouseResource extends JsonResource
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
            'warehouseId' => $this->warehouse_id,
            'default' => (bool)$this->default,
            'private' => (bool)$this->private,
            'virtual' => (bool)$this->virtual,
            'wholesale' => (bool)$this->wholesale,
            'defaultWholesale' => (bool)$this->default_wholesale,
            'totalItems' => (int)$this->total_items,
            'totalCost' => (double)$this->total_cost,
            'address' => $this->address,
            'address2' => $this->address2,
            'apt' => $this->apt,
            'city' => $this->city,
            'state' => $this->state,
            'country' => $this->country,
            'zip' => $this->zip,
            'status' => (int)$this->status,
            'canBeDefault' => (bool)Warehouse::query()->where('default', true)
                    ->where('id', '!=', $this->id)->count() <= 0,
            'canBeDefaultWholesale' => (bool)Warehouse::query()->where('default_wholesale', true)
                    ->where('id', '!=', $this->id)->count() <= 0,
            'canBeDeleted' => (bool)($this->total_items <= 0),
            'createdAt' => $this->created_at->timestamp,
            'updatedAt' => $this->updated_at->timestamp,
        ];
    }
}
