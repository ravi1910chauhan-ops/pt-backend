<?php
namespace App\Http\Resources\Api\Csv\ReturnTask;

use App\Http\Resources\Traits\ExportTrait;
use App\Models\ReturnTask\ReturnTask;
use App\Services\Geo\GeoService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReturnTaskExportResource extends JsonResource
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
        /** @var ReturnTask $this */
        $geoService = new GeoService();
        $ticket = $this->ticket;
        return [
            'ID' => (int)$this->id,
            'Status' => $this->getStatusName($this->status),
            'Tracking number' => $this->trackingNumbers ? $this->trackingNumbers->implode('tracking_number', ', ') : '',
            'Item SKU' => $this->getItemsSku(),
            'Items Q-ty' => $this->getItemsQuantity(),
            'Warehouse' => $this->warehouse ? $this->warehouse->warehouse_id : '',
            'Ticket ID' => $this->ticket_id,
            'Ticket Buyer' => $ticket ? 'ID' . $ticket->buyer->uid . ' ' . $ticket->buyer->fullname() : '',
            'RMA Tracking' => count($this->rmaTrackings) > 0
                ? $this->rmaTrackings()->latest()->first()->tracking_number : '',
            'Receipt ID' => $this->receipt_id,
            'Created' => date('m/d/Y h:i A', $geoService->getUserTimestamp(strtotime($this->created_at))),
            'Created by' => $this->createdUser ? 'ID' . $this->createdUser->uid .
                ' ' . $this->createdUser->fullname() : '',
        ];
    }
}
