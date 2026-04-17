<?php
namespace App\Http\Resources\Api\TrackingNumber;

use App\Http\Resources\Api\Image\ImageResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PackageItemResource extends JsonResource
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
            'title' => $this->item->title,
            'upc' => $this->item->upc,
            'model' => $this->item->model,
            'images' => $this->item->imageRelation ? new ImageResource($this->item->imageRelation->image) : null,
            'sku' => $this->item->sku,
            'receiptId' => (int)$this->receipt_id,
            'warehouse' => [
                'id' => (int)$this->receipt->warehouse_id,
                'warehouseId' => $this->receipt->warehouse->warehouse_id,
            ],
            'expectedQuantity' => (int)$this->expected_qty,
            'receivedQuantity' => (int)$this->received_qty,
            'cost' => round((double)$this->cost, 2),
            'commission' => round((double)$this->commission, 2),
            'totalCost' => (double)$this->getTotalPrice(),
            'createdAt' => $this->receipt->created_at->timestamp,
            'updatedAt' => $this->receipt->updated_at->timestamp,
            'itemId' => $this->item ? $this->item->id : null,
        ];
    }
}
