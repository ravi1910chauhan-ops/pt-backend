<?php

namespace App\Http\Resources\Api\Deal;

use App\Models\Deal\Deal;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Api\Note\NoteResource;
use App\Http\Resources\Api\Flag\FlagResource;
use App\Http\Resources\Api\Item\DealItemResource;

class DealListResource extends Js   onResource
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
            'id' => (int) $this->id,
            'deal_id' => $this->deal_id,
            'title' => $this->title,
            'upc' => $this->upc,
            'model' => $this->model,
            'cost' => (string) round((double) $this->cost, 2),
            'commission' => (string) round((double) $this->commission, 2),
            'total' => (string) round((double) $this->total, 2),
            'in_store' => (bool) $this->in_store,
            'is_active' => (int) ($this->active ? 1 : 0),
            'active' => (bool) $this->active,
            'on_sale' => (bool) $this->on_sale,
            'location' => $this->location,
            'instruction_message' => $this->instruction_message,
            'image' => $this->image,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'notes' => NoteResource::collection($this->whenLoaded('notes')),
            'flags' => FlagResource::collection($this->whenLoaded('flags')),
            'deal_items' => DealItemResource::collection($this->whenLoaded('dealItems')),
        ];
    }
}
