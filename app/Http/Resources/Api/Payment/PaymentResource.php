<?php
namespace App\Http\Resources\Api\Payment;

use App\Services\Balance\UserBalanceService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PaymentResource extends JsonResource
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
            'id' => $this->id,
            'buyer' => [
                'id' => (int)$this->user->id,
                'uid' => (int)$this->user->uid,
                'firstName' => $this->user->profile ? $this->user->profile->first_name : null,
                'lastName' => $this->user->profile ? $this->user->profile->last_name : null,
                'email' => $this->user->email,
                'wholesaler' => $this->user->profile ? (bool)$this->user->profile->wholesaler : null,
            ],
            // TODO: use $this->user->balance instead of calling a service when calculation will be checked
            'balance' => $this->user ? (new UserBalanceService())->getBalance($this->user) : 0.0,
            'linkIcon' => null,
            'type' => (int)$this->type,
            'amount' => (double)$this->amount,
            'echeckEmail' => $this->echeck_email,
            'payToFullName' => $this->payto_fullname,
            'memo' => $this->memo,
            'achAccountNumber' => $this->ach,
            'routingNumber' => $this->routing_number,
            'achType' => $this->ach_type,
            'achName' => $this->ach_name,
            'notes' => $this->notes,
            'receiptId' => $this->receipt_id,
            'requested' => $this->created_at->timestamp,
            'sent' => $this->sent_at,
            'address' => $this->address,
            'address2' => $this->address2,
            'zip' => $this->zip,
            'apt' => $this->apt,
            'city' => $this->city,
            'state' => $this->state,
            'checkNumber' => !empty($this->check_number) ?
                str_pad((string)$this->check_number, 5, '0', STR_PAD_LEFT) : null,
            'status' => (int)$this->status,
            'createdDate' => $this->created_at->timestamp,
            'createdAt' => $this->created_at->timestamp,
            'updatedAt' => $this->updated_at->timestamp,
        ];
    }
}
