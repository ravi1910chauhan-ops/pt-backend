<?php

namespace App\Http\Resources\Api\Item;

use App\Http\Resources\Api\BoxType\BoxTypeResource;
use App\Http\Resources\Api\Image\ImageResource;
use App\Models\Item\Item;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ItemResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     * @return array
     */
    public function toArray($request)
    {
        /** @var Item $this */
        return [
            'id' => (int)$this->id,
            'sku' => $this->sku,
            'title' => $this->title,
            'cost' => round((double)$this->cost, 2),
            'inventory' => (int)$this->inventory,
            'totalCost' => (double)$this->total_cost,
            'canBeDeleted' => true, // TODO: previously $this->can_be_deleted suggest to remove it
            'doubleVerify' => (bool)$this->double_verify,
            'serialRequired' => (bool)$this->serial_required,
            'sellercloudSerialRequired' => (bool)$this->sellercloud_serial_required,
            'images' => $this->imageRelation ? new ImageResource($this->imageRelation->image) : null,
            'upc' => $this->upc,
            'upcLink' => $this->upc_url,
            'model' => $this->model,
            'partNumber' => $this->part_number,
            'brand' => $this->brand,
            'asin' => $this->asin,
            'requiredSerialLength' => (int)$this->required_serial_length,
            'description' => $this->description,
            'color' => $this->color,
            'dimension' => $this->dimension,
            'weight' => (double)$this->weight,
            'price' => (double)$this->price,
            'calculatedCost' => round((double)$this->calculated_cost, 2),
            'calculatedCostAt' => $this->calculated_cost_at,
            'commission' => (double)$this->commission,
            'boxQuantity' => (int)$this->box_quantity,
            'boxWeight' => (double)$this->box_weight,
            'boxType' => $this->boxType ? new BoxTypeResource($this->boxType) : null,
            'status' => (int)$this->status,
            'hasReceipts' => (bool)$this->receipts()->exists(), // field is needed to check serial length disabling
            'hasInvoices' => (bool)$this->invoices()->exists(), // field is needed to check serial length disabling
            'createdAt' => $this->created_at->timestamp,
            'updatedAt' => $this->updated_at->timestamp,
            'sync' => (bool)$this->sync,
            'receiveByDate' => $this->receive_by_date,
        ];
    }
}
