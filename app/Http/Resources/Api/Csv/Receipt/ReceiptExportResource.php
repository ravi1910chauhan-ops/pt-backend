<?php
namespace App\Http\Resources\Api\Csv\Receipt;

use App\Http\Resources\Traits\ExportTrait;
use App\Models\Receipt\Receipt;
use App\Services\Geo\GeoService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;

class ReceiptExportResource extends JsonResource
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
        $name = '';
        $geoService = new GeoService();
        $tn = '';
        foreach ($this->trackingNumbers as $this->trackingNumber) {
            $tn .= $this->trackingNumber->tracking_number . ',';
        }
        $tn = trim($tn, ',');
        if ($this->createdUser && $this->createdUser->profile) {
            $name = ', ' . $this->createdUser->profile->first_name . ' ' .
                $this->createdUser->profile->last_name;
        }
        $returnArr = [
            'Receipt Id' => (int)$this->id,
            'Buyer' => $this->buyer ? (int)$this->buyer->uid : 0,
            'Verified' => (bool)($this->status == Receipt::STATUS_VERIFIED),
            'Void' => (bool)$this->void,
            'Type' => $this->resource->getTypeName(),
            'Delivery' => $this->resource->getDeliveryMethodName(),
            'Warehouse' => $this->warehouse->warehouse_id,
            //'Count' => (int)$this->getItemsCount(),
            //'Items q-ty' => (int)$this->getReceivedItemsQuantity(),
            //'Total cost' => (double)$this->getTotalPrice(),
            'Notes' => (string)$this->notes,
            'Created' => date('m/d/Y h:i A', $geoService->getUserTimestamp(strtotime($this->created_at))),
            'Created by' => (int)$this->createdUser->uid . $name,
            'TN' => $tn,
            'SKU' => $this->item_sku,
            'Title' => $this->item_title,
            'UPC' => $this->item_upc,
            'Received Qty' => $this->item_quantity,
            'Cost' => round($this->item_cost, 2),
            'Commission' => round($this->item_commission, 2),
            'Total cost' => $this->item_quantity*($this->item_cost + $this->item_commission),
        ];

        if (Auth::user()->isBuyer()) {
            unset($returnArr['Created by']);
        }

        return $returnArr;
    }
}
