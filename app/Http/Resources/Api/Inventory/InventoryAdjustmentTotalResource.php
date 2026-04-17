<?php

namespace App\Http\Resources\Api\Inventory;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\DB;

class InventoryAdjustmentTotalResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'records' => $this->count(),
            'quantity' => (int)$this->sum('quantity'),
            'totalCost' => (double)$this->sum(DB::raw('quantity * cost'))
        ];
    }
}
