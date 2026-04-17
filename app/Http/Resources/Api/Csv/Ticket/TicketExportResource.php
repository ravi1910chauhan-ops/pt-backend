<?php
namespace App\Http\Resources\Api\Csv\Ticket;

use App\Http\Resources\Traits\ExportTrait;
use App\Models\Ticket\Ticket;
use App\Services\Geo\GeoService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TicketExportResource extends JsonResource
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
        return [
            'ID' => $this->id,
            'Type'=> collect($this->types)->pluck('type.title')->implode(','),
            'Title' => $this->title,
            'Buyer' => $this->buyer ? (int)$this->buyer->uid : '',
            'Priority' => Ticket::getPriorityName($this->priority),
            'Status' => Ticket::getStatusName($this->status),
            'Last answer' => $this->last_message_role == Ticket::LAST_MESSAGE_EMPLOYEE ? 'employee' : 'buyer',
            'Return task' => '',
            'Created' => date('m/d/Y h:i A', $geoService->getUserTimestamp(strtotime($this->created_at))),
            'Modified' => date('m/d/Y h:i A', $geoService->getUserTimestamp(strtotime($this->updated_at))),
            'Employee' => $this->employee ? (int)$this->employee->uid : '',
        ];
    }
}
