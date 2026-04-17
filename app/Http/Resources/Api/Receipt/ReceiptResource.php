<?php
namespace App\Http\Resources\Api\Receipt;

use App\Http\Resources\Api\ReturnTask\ReturnTaskResource;
use App\Http\Resources\Api\TrackingNumber\TrackingNumberResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReceiptResource extends JsonResource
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
            'id' => (int)$this->id,
            'receiptType' => (int)$this->receipt_type,
            'status' => (int)$this->status,
            'manualStatus' => (bool)$this->manual_status,
            'total' => (double)$this->total_cost,
            'itemsCount' => (int)$this->items_count,
            'itemsReceivedQuantity' => (int)$this->items_received_qty,
            'warehouse' => [
                'id' => (int)$this->warehouse_id,
                'warehouseId' => $this->warehouse->warehouse_id,
            ],
            'deliveryMethod' => (int)$this->delivery_method,
            'trackingNumbers' => TrackingNumberResource::collection($this->trackingNumbers),
            'items' => ReceiptItemResource::collection($this->items()->with('item.imageRelation.image.child')->get()),
            // 'deals' => $this->deals->map(function ($rd) {
            //     return [
            //         'id' => (int)$rd->deal_id,
            //         'title' => (string)$rd->title,
            //         'image' => (string)$rd->image,
            //         'cost' => (double)$rd->cost,
            //         'commission' => (double)$rd->commission,
            //         'createdAt' => $rd->created_at ? $rd->created_at->timestamp : null,
            //         'updatedAt' => $rd->updated_at ? $rd->updated_at->timestamp : null,
            //     ];
            // }),
            // 'deals' => ReceiptDealResource::collection(
            //     $this->deals()->with('flags', 'notes', 'dealItems')->get()
            // ),
            'deals' => $this->deals->map(function ($rd) {
                return [
                    'id' => (int)$rd->deal_id, // numeric id
                    'deal_id' => (string)$rd->deal_id, // unique deal code
                    'title' => (string)$rd->title,
                    'image' => (string)$rd->image,
                    'cost' => (double)$rd->cost,
                    'commission' => (double)$rd->commission,
                    'total' => (double)$rd->total,
                    'notes' => $rd->notes ? $rd->notes->map(fn($n) => $n->text) : [],
                    'flags' => $rd->flags ? $rd->flags->map(fn($f) => $f->label) : [],
                    'deal_items' => $rd->deal_items ? $rd->deal_items->map(function ($item) {
                        return [
                            'id' => (int)$item->id,
                            'title' => (string)$item->title,
                            'cost' => (float)($item->cost ?? 0),
                            'commission' => (float)($item->commission ?? 0),
                            'total_cost' => (float)($item->total ?? 0),
                            'calculatedCost' => (float)($item->calculatedCost ?? 0),
                            'commitment_items' => $item->commitmentItems ? $item->commitmentItems->map(function ($commitment) {
                                return [
                                    'first_name' => (string)$commitment->first_name,
                                    'last_name'  => (string)$commitment->last_name,
                                    'commit_qty' => (int)$commitment->commit_qty,
                                    'receive_qty'=> (int)$commitment->receive_qty,
                                ];
                            }) : [],
                        ];
                    }) : [],
                    'location' => $rd->location ? $rd->location->map(fn($loc) => ['title' => $loc->title]) : [],
                    'created_at' => $rd->created_at ? $rd->created_at->toIso8601String() : null,
                    'updated_at' => $rd->updated_at ? $rd->updated_at->toIso8601String() : null,
                ];
            }),
            'buyer' => [
                'id' => $this->buyer ? (int)$this->buyer->id : null,
                'uid' => $this->buyer ? (int)$this->buyer->uid : null,
                'firstName' => $this->buyer && $this->buyer->profile ? $this->buyer->profile->first_name : null,
                'lastName' => $this->buyer && $this->buyer->profile ? $this->buyer->profile->last_name : null,
                'email' => $this->buyer ? $this->buyer->email : null,
            ],
            // 'createdBy' => [
            //     'id' => (int)$this->createdUser->id,
            //     'uid' => (int)$this->createdUser->uid,
            //     'firstName' => $this->createdUser->profile->first_name,
            //     'lastName' => $this->createdUser->profile->last_name,
            //     'email' => $this->createdUser->email,
            // ],
            'createdBy' => $this->createdUser ? [
                'id' => (int)$this->createdUser->id,
                'uid' => (int)$this->createdUser->uid,
                'firstName' => $this->createdUser->profile?->first_name,
                'lastName' => $this->createdUser->profile?->last_name,
                'email' => $this->createdUser->email,
            ] : null,
            'returnTask' => $this->returnTask ? new ReturnTaskResource($this->returnTask) : [],
            'notes' => (string)$this->notes,
            'void' => (bool)$this->void,
            'active' => (bool)$this->active,
            'wpo' => (bool)$this->wpo,
            'createdAt' => $this->created_at->timestamp,
            'updatedAt' => $this->updated_at->timestamp,
            'filter_has_serials' => (bool)$this->filter_has_serials,
        ];
    }
}`