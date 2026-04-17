<?php
namespace App\Http\Resources\Api\Csv\Payment;

use App\Http\Resources\Traits\ExportTrait;
use App\Models\Auth\User;
use App\Models\Payment\Payment;
use App\Services\Geo\GeoService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;

class PaymentExportResource extends JsonResource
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
        /** @var User $user */
        $user = Auth::user();

        $sentAt = !empty($this->sent_at)
            ? date('m/d/Y h:i A', $geoService->getUserTimestamp($this->sent_at)) : null;

        $response = [
            'ID' => $this->id,
            'Buyer' => (int)$this->user->uid,
            'Status' => Payment::getStatusName($this->status),
            'Type' => Payment::getTypeName($this->type),
            'Check number' => $this->check_number,
            'Amount' => (double)$this->amount,
            'Pay to' => $this->payto_fullname,
            'Memo' => $this->memo,
            'Notes' => $this->notes,
            'Created' => date('m/d/Y h:i A', $geoService->getUserTimestamp($this->created_at->timestamp)),
            'Sent' => $sentAt,
            'Receipt ID' => $this->receipt_id,
        ];

        if ($user && $user->isBuyer()) {
            unset($response['Buyer']);
        }

        return $response;
    }
}
