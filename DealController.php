<?php

namespace App\Http\Controllers\Backend\Testutil;

use App\Http\Controllers\Controller;
use App\Models\Deal\Deal;
use App\Models\Deal\DealItem;
use App\Models\Deal\DealNote;
use App\Models\Deal\DealFlag;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DealController extends Controller
{
    public function index()
    {
        $deals = Deal::with(['notes', 'flags', 'dealItems'])->get();
        return response()->json($deals, Response::HTTP_OK);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'upc' => 'nullable|string|max:255',
            'model' => 'nullable|string|max:255',
            'cost' => 'required|numeric',
            'commission' => 'required|numeric',
            'in_store' => 'boolean',
            'active' => 'boolean',
            'on_sale' => 'boolean',
            'location' => 'nullable|string',
            'images' => 'nullable|array',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
            'instruction_message' => 'nullable|string',
            'selectedItems' => 'nullable|array',
            'selectedItems.*' => 'integer|exists:items,id',
            'items' => 'nullable|array',
            'notes' => 'nullable|array',
            'notes.*.note_title' => 'required_with:notes|string',
            'notes.*.note_description' => 'nullable|string',
            'flags' => 'nullable|array',
            'flags.*.flag_title' => 'required_with:flags|string',
            'flags.*.flag_color' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), Response::HTTP_BAD_REQUEST);
        }

        DB::beginTransaction();
        try {
            $dealId = $request->deal_id ?? Str::uuid();
            $imageUrl = $this->extractImageUrlFromRequest($request);
            
            $deal = Deal::create([
                'deal_id' => $dealId,
                'title' => $request->title,
                'upc' => $request->upc ?? '',
                'model' => $request->model ?? '',
                'cost' => $request->cost,
                'commission' => $request->commission,
                'total' => $request->total ?? ($request->cost + $request->commission),
                'in_store' => $request->in_store ?? false,
                'active' => $request->active ?? false,
                'on_sale' => $request->on_sale ?? false,
                'location' => $request->location,
                'image' => $imageUrl,
                'instruction_message' => $request->instruction_message,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
            ]);

            if ($request->has('notes') && is_array($request->notes)) {
                $this->attachNotes($deal, $request->notes);
            }
            
            if ($request->has('flags') && is_array($request->flags)) {
                $this->attachFlags($deal, $request->flags);
            }
            
            if ($request->has('selectedItems') && is_array($request->selectedItems)) {
                $this->attachItems($deal, $request->selectedItems);
            } elseif ($request->has('items') && is_array($request->items)) {
                $this->attachCustomItems($deal, $request->items);
            }

            DB::commit();

            $deal->load(['notes', 'flags', 'dealItems']);
            return response()->json($deal, Response::HTTP_CREATED);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], Response::HTTP_BAD_REQUEST);
        }
    }

    public function show($id)
    {
        $deal = Deal::with(['notes', 'flags', 'dealItems'])
            ->where('id', $id)
            ->first();

        if (!$deal) {
            $deal = Deal::with(['notes', 'flags', 'dealItems'])
                ->where('deal_id', $id)
                ->first();
            
            if (!$deal) {
                return response()->json(['error' => 'Deal not found'], Response::HTTP_NOT_FOUND);
            }
        }

        return response()->json($deal, Response::HTTP_OK);
    }

    public function update(Request $request, $id)
    {
        $deal = Deal::where('id', $id)->first();
        
        if (!$deal) {
            $deal = Deal::where('deal_id', $id)->first();
            
            if (!$deal) {
                return response()->json(['error' => 'Deal not found'], Response::HTTP_NOT_FOUND);
            }
        }

        $validator = Validator::make($request->all(), [
            'title' => 'string|max:255',
            'upc' => 'nullable|string|max:255',
            'model' => 'nullable|string|max:255',
            'cost' => 'numeric',
            'commission' => 'numeric',
            'in_store' => 'boolean',
            'active' => 'boolean',
            'on_sale' => 'boolean',
            'location' => 'nullable|string',
            'images' => 'nullable|array',
            'instruction_message' => 'nullable|string',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
            'selectedItems' => 'nullable|array',
            'selectedItems.*' => 'integer|exists:items,id',
            'items' => 'nullable|array',
            'notes' => 'nullable|array',
            'notes.*.note_title' => 'required_with:notes|string',
            'notes.*.note_description' => 'nullable|string',
            'flags' => 'nullable|array',
            'flags.*.flag_title' => 'required_with:flags|string',
            'flags.*.flag_color' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), Response::HTTP_BAD_REQUEST);
        }

        DB::beginTransaction();
        try {
            $updateData = $request->only([
                'title', 'upc', 'model', 'cost', 'commission', 'total',
                'in_store', 'active', 'on_sale', 'location', 'instruction_message', 
                'start_date', 'end_date'
            ]);
            
            $imageUrl = $this->extractImageUrlFromRequest($request);
            if (!empty($imageUrl)) {
                $updateData['image'] = $imageUrl;
            }
            
            $deal->update($updateData);

            if ($request->has('total') === false && $request->has('cost') && $request->has('commission')) {
                $deal->update(['total' => $request->cost + $request->commission]);
            }

            if ($request->has('notes')) {
                $this->attachNotes($deal, $request->notes, true);
            }

            if ($request->has('flags')) {
                $this->attachFlags($deal, $request->flags, true);
            }

            if ($request->has('selectedItems')) {
                $this->attachItems($deal, $request->selectedItems, true);
            } elseif ($request->has('items')) {
                $this->attachCustomItems($deal, $request->items, true);
            }

            DB::commit();

            $deal->load(['notes', 'flags', 'dealItems']);
            return response()->json($deal, Response::HTTP_OK);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], Response::HTTP_BAD_REQUEST);
        }
    }

    public function destroy($id)
    {
        $deal = Deal::where('id', $id)->first();
        
        if (!$deal) {
            $deal = Deal::where('deal_id', $id)->first();
            
            if (!$deal) {
                return response()->json(['error' => 'Deal not found'], Response::HTTP_NOT_FOUND);
            }
        }

        DB::beginTransaction();
        try {
            DealNote::where('deal_id', $deal->id)->delete();
            DealFlag::where('deal_id', $deal->id)->delete();
            DealItem::where('deal_id', $deal->id)->delete();
            $deal->delete();

            DB::commit();
            return response()->json(null, Response::HTTP_NO_CONTENT);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], Response::HTTP_BAD_REQUEST);
        }
    }

    private function extractImageUrlFromRequest(Request $request)
    {
        $imageUrl = '';
        
        if ($request->has('images') && is_array($request->images) && count($request->images) > 0) {
            $firstImage = $request->images[0];
            
            if (is_array($firstImage) && isset($firstImage['url'])) {
                $imageUrl = $firstImage['url'];
            } elseif (is_object($firstImage) && isset($firstImage->url)) {
                $imageUrl = $firstImage->url;
            }
        } elseif ($request->has('image') && !empty($request->image)) {
            $imageUrl = $request->image;
        }
        
        return $imageUrl;
    }

    private function attachNotes(Deal $deal, array $notes, bool $clearExisting = false)
    {
        if ($clearExisting) {
            DealNote::where('deal_id', $deal->id)->delete();
        }

        $notesToCreate = [];
        foreach ($notes as $note) {
            if (empty($note['note_title'])) {
                continue;
            }

            $notesToCreate[] = [
                'deal_id' => $deal->id,
                'note_title' => $note['note_title'] ?? '',
                'note_description' => $note['note_description'] ?? '',
                'is_selected' => $note['is_selected'] ?? false,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        if (!empty($notesToCreate)) {
            DealNote::insert($notesToCreate);
        }
    }

    private function attachFlags(Deal $deal, array $flags, bool $clearExisting = false)
    {
        if ($clearExisting) {
            DealFlag::where('deal_id', $deal->id)->delete();
        }

        $flagsToCreate = [];
        foreach ($flags as $flag) {
            if (empty($flag['flag_title'])) {
                continue;
            }

            $flagsToCreate[] = [
                'deal_id' => $deal->id,
                'flag_title' => $flag['flag_title'] ?? '',
                'flag_color' => $flag['flag_color'] ?? '#B71C1C',
                'is_selected' => $flag['is_selected'] ?? false,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        if (!empty($flagsToCreate)) {
            DealFlag::insert($flagsToCreate);
        }
    }

    private function attachItems(Deal $deal, array $itemIds, bool $clearExisting = false)
    {
        if ($clearExisting) {
            DealItem::where('deal_id', $deal->id)->delete();
        }

        foreach ($itemIds as $itemId) {
            $item = Item::find($itemId);
            
            if ($item) {
                DealItem::create([
                    'deal_id' => $deal->id,
                    'item_id' => $itemId,
                    'title' => $item->title ?? '',
                    'model' => $item->model ?? '',
                    'upc' => $item->upc ?? '',
                    'sku' => $item->sku ?? '',
                    'cost' => $item->cost ?? 0,
                    'inventory' => $item->inventory ?? 0,
                    'totalCost' => $item->totalCost ?? 0,
                    'canBeDeleted' => $item->canBeDeleted ?? true,
                    'doubleVerify' => $item->doubleVerify ?? false,
                    'serialRequired' => $item->serialRequired ?? false,
                    'sellercloudSerialRequired' => $item->sellercloudSerialRequired ?? false,
                    'images' => $item->images ?? null,
                    'upcLink' => $item->upcLink ?? null,
                    'partNumber' => $item->partNumber ?? '',
                    'brand' => $item->brand ?? '',
                    'asin' => $item->asin ?? '',
                    'requiredSerialLength' => $item->requiredSerialLength ?? 0,
                    'description' => $item->description ?? '',
                    'color' => $item->color ?? '',
                    'dimension' => $item->dimension ?? '',
                    'weight' => $item->weight ?? 0,
                    'price' => $item->price ?? 0,
                    'calculatedCost' => $item->calculatedCost ?? 0,
                    'calculatedCostAt' => $item->calculatedCostAt ?? null,
                    'commission' => $item->commission ?? 0,
                    'boxQuantity' => $item->boxQuantity ?? 0,
                    'boxWeight' => $item->boxWeight ?? 0,
                    'status' => $item->status ?? null,
                    'sync' => $item->sync ?? false,
                    'receiveByDate' => $item->receiveByDate ?? null,
                    'capacity' => $item->capacity ?? '',
                    'maxQuantity' => $item->maxQuantity ?? '',
                    'is_selected' => 1,
                ]);
            }
        }
    }

    private function attachCustomItems(Deal $deal, array $items, bool $clearExisting = false)
    {
        if ($clearExisting) {
            DealItem::where('deal_id', $deal->id)->delete();
        }

        foreach ($items as $item) {
            $itemId = $item['id'] ?? null;
            
            if (empty($itemId)) {
                $existingItem = Item::where('title', $item['title'] ?? '')
                    ->where('model', $item['model'] ?? '')
                    ->where('upc', $item['upc'] ?? '')
                    ->first();
                
                if ($existingItem) {
                    $itemId = $existingItem->id;
                } else {
                    $newItem = new Item();
                    $newItem->title = $item['title'] ?? '';
                    $newItem->model = $item['model'] ?? '';
                    $newItem->upc = $item['upc'] ?? '';
                    $newItem->sku = $item['sku'] ?? '';
                    $newItem->cost = $item['cost'] ?? 0;
                    $newItem->inventory = $item['inventory'] ?? 0;
                    $newItem->status = 1;
                    $newItem->can_be_deleted = 1;
                    $newItem->save();
                    
                    $itemId = $newItem->id;
                }
            }
            
            $stores = null;
            if (isset($item['stores']) && is_array($item['stores'])) {
                $stores = json_encode($item['stores']);
            }
            
            DealItem::create([
                'deal_id' => $deal->id,
                'item_id' => $itemId,
                'title' => $item['title'] ?? '',
                'model' => $item['model'] ?? '',
                'upc' => $item['upc'] ?? '',
                'sku' => $item['sku'] ?? '',
                'cost' => $item['cost'] ?? 0,
                'inventory' => $item['inventory'] ?? 0,
                'totalCost' => $item['totalCost'] ?? 0,
                'canBeDeleted' => $item['canBeDeleted'] ?? true,
                'doubleVerify' => $item['doubleVerify'] ?? false,
                'serialRequired' => $item['serialRequired'] ?? false,
                'sellercloudSerialRequired' => $item['sellercloudSerialRequired'] ?? false,
                'images' => isset($item['images']) ? json_encode($item['images']) : null,
                'upcLink' => $item['upcLink'] ?? null,
                'partNumber' => $item['partNumber'] ?? '',
                'brand' => $item['brand'] ?? '',
                'asin' => $item['asin'] ?? '',
                'requiredSerialLength' => $item['requiredSerialLength'] ?? 0,
                'description' => $item['description'] ?? '',
                'color' => $item['color'] ?? '',
                'dimension' => $item['dimension'] ?? '',
                'weight' => $item['weight'] ?? 0,
                'price' => $item['price'] ?? 0,
                'calculatedCost' => $item['calculatedCost'] ?? 0,
                'calculatedCostAt' => $item['calculatedCostAt'] ?? null,
                'commission' => $item['commission'] ?? 0,
                'boxQuantity' => $item['boxQuantity'] ?? 0,
                'boxWeight' => $item['boxWeight'] ?? 0,
                'status' => $item['status'] ?? null,
                'sync' => $item['sync'] ?? false,
                'receiveByDate' => $item['receiveByDate'] ?? null,
                'capacity' => $item['capacity'] ?? '',
                'maxQuantity' => $item['maxQuantity'] ?? '',
                'is_selected' => 1,
                'stores' => $stores,
            ]);
        }
    }
}
