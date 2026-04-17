<?php
namespace App\Http\Resources\Api\Inventory;

use App\Http\Resources\Api\Image\ImageResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InventoryAdjustmentResource extends JsonResource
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
            'id'    => $this->id,
            'images' => $this->item->imageRelation ? new ImageResource($this->item->imageRelation->image) : null,
            'isActive' => (bool)$this->isActive(),
            'title'  => $this->item->title,
            'upc'  => $this->item->upc,
            'upcLink'  => $this->item->upc_url,
            'sku'  => $this->item->sku ?? null,
            'cost'  => (float)$this->cost,
            'quantity'  => (int)$this->quantity,
            'totalCost'  => $this->getTotalCost(),
            'notes'  => $this->notes,
            'createdAt'  => $this->created_at->timestamp,
            'updatedAt'  => $this->updated_at->timestamp,
            'warehouseId' => $this->warehouse->warehouse_id,
            'createdBy' => [
                'uid' => $this->user->uid,
                'firstName' => $this->user->profile->first_name,
                'lastName' => $this->user->profile->last_name,
                'email' => $this->user->email,
            ],
            'itemId' => $this->item ? $this->item->id : null,
        ];
    }
}
