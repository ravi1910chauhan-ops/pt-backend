<?php
namespace App\Http\Resources\Api\Invoice;

use App\Http\Resources\Api\Image\ImageResource;
use App\Http\Resources\Api\Serial\SerialResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InvoiceItemResource extends JsonResource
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
            'invoiceId' => (int)$this->invoice_id,
            'itemId' => (int)$this->item_id,
            'title' => $this->item->title,
            'sku' => $this->item->sku,
            'upc' => $this->item->upc,
            'logo' => $this->item->imageRelation ? new ImageResource($this->item->imageRelation->image) : null,
            'quantity' => (int)$this->quantity,
            'price' => $this->price !== null ? (double)$this->price : null,
            'serials' => SerialResource::collection(
                $this->item->serialHistories()->with('serialModel')->where('invoice_id', $this->invoice_id)->get()
            ),
            'serialRequired' => (bool)$this->item->serial_required,
            'requiredSerialLength' => (int)$this->item->required_serial_length,
            'createdAt' => $this->created_at->timestamp,
            'updatedAt' => $this->updated_at->timestamp,
        ];
    }
}
