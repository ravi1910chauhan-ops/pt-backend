<?php
namespace App\Http\Resources\Api\Csv\Invoice;

use App\Http\Resources\Traits\ExportTrait;
use App\Services\Geo\GeoService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InvoiceExportResource extends JsonResource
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
        $geoService = new GeoService();
        $dueDate = !empty($this->due_date)
            ? date('m/d/Y h:i A', $geoService->getUserTimestamp($this->due_date)) : null;
        $tn = '';
        foreach ($this->trackingNumbers as $this->trackingNumber) {
            $tn .= $this->trackingNumber->tracking_number . ',';
        }
        $tn = trim($tn, ',');

        return [
            'Invoice ID' => $this->id,
            'Wholesaler' => (int)$this->buyer->uid,
            'Warehouse' => $this->warehouse->warehouse_id,
            'Count' => (int)$this->items_count,
            'Items q-ty' => (int)$this->items_quantity,
            'Total price' => (double)$this->total_cost,
            'Due date' => $dueDate,
            'Sellercloud order' => $this->sync_id,
            'Status' => $this->resource->getStatusName(),
            'Notes' => $this->notes,
            'Created' => date('m/d/Y h:i A', $geoService->getUserTimestamp($this->created_at->timestamp)),
            'Created by' => (int)$this->createdUser->uid,
            'TN' => $tn,
            'SKU' => $this->item_sku,
            'Title' => $this->item_title,
            'UPC' => $this->item_upc,
            'Qty' => $this->item_quantity,
            'Unit cost' => $this->item_price,
            'Total cost' => $this->item_price * $this->item_quantity,
        ];
    }
}
