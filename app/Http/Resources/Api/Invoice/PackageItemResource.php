<?php
namespace App\Http\Resources\Api\Invoice;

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
            'invoiceId' => (int)$this->invoice_id,
            'quantity' => (int)$this->quantity,
            'price' => round((double)$this->price, 2),
            'totalPrice' => (double)$this->total_price,
            'createdAt' => $this->invoice->created_at->timestamp,
            'updatedAt' => $this->invoice->updated_at->timestamp,
            'itemId' => $this->item ? $this->item->id : null,
        ];
    }
}
