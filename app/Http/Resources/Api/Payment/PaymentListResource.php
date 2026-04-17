<?php

namespace App\Http\Resources\Api\Payment;

use App\Models\Auth\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;

class PaymentListResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     * @return array
     */
    public function toArray($request): array
    {
        /** @var User $user */
        $user = Auth::user();
        $response = [
            'id' => $this->id,
            'buyer' => [
                'id' => (int)$this->user->id,
                'uid' => (int)$this->user->uid,
                'firstName' => $this->user->profile ? $this->user->profile->first_name : null,
                'lastName' => $this->user->profile ? $this->user->profile->last_name : null,
                'email' => $this->user->email,
                'wholesaler' => $this->user->profile ? (bool)$this->user->profile->wholesaler : null,
            ],
            'type' => (int)$this->type,
            'amount' => (double)$this->amount,
            'balance' => $this->user ? (double)$this->user->balance : 0.00,
            'historicalBalance' => (double)$this->historical_balance,
            'payToFullName' => $this->payto_fullname,
            'notes' => $this->notes,
            'sent' => $this->sent_at,
            'status' => (int)$this->status,
            'requested' => $this->created_at->timestamp,
            'receiptId' => $this->receipt_id,
            'checkNumber' => !empty($this->check_number) ?
                str_pad((string)$this->check_number, 5, '0', STR_PAD_LEFT) : null,
            'createdAt' => $this->created_at->timestamp,
            'updatedAt' => $this->updated_at->timestamp,
        ];

        if ($user && $user->isBuyer()) {
            $response['buyer'] = null;
        }

        return $response;
    }
}
