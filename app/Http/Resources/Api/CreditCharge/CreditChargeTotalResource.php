<?php

namespace App\Http\Resources\Api\CreditCharge;

use App\Models\Auth\User;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;
use App\Models\CreditCharge\CreditCharge;

class CreditChargeTotalResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray($request): array
    {
        /** @var User $user */
        $user = Auth::user();
        /** @var Builder $query */
        $query = $this->resource;
        $totalRecords = $query->count();
        $totalSum = collect($query->get())->sum('amount');
        if ($user && ($user->isBuyer() || $user->isReciver())) {
            $totalRecords = $query->where('buyer_id', $user->id)->count();
            $totalSum = collect($query->where('buyer_id', $user->id)->get())->sum('amount');
        }
        return [
            'totalRecords' => (int)$totalRecords,
            'totalAmount' => (double)$totalSum
        ];
    }
}
