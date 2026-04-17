<?php
namespace App\Http\Resources\Api\Receipt;

use App\Http\Resources\Api\Image\ImageResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReceiptItemResource extends JsonResource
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
            'receiptId' => (int)$this->receipt_id,
            'itemId' => (int)$this->item_id,
            'title' => $this->item->title,
            'model' => $this->item->model,
            'sku' => $this->item->sku,
            'upc' => $this->item->upc,
            'logo' => $this->item->imageRelation ? new ImageResource($this->item->imageRelation->image) : null,
            'expectedQuantity' => (int)$this->expected_qty,
            'receivedQuantity' => (int)$this->received_qty,
            'cost' => $this->cost !== null ? round((double)$this->cost, 2) : null,
            'commission' => $this->commission !== null ? round((double)$this->commission, 2) : 0,
            'serials' => ReceiptSerialResource::collection(
                $this->item->serialHistories()->with('serialModel')->where('receipt_id', $this->receipt_id)->get()
            ),
            'serialRequired' => (bool)$this->item->serial_required,
            'requiredSerialLength' => (int)$this->item->required_serial_length,
            'createdAt' => $this->created_at->timestamp,
            'updatedAt' => $this->updated_at->timestamp,
        ];
    }
}
