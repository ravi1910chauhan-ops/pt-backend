<?php

namespace App\Http\Controllers\Backend\Testutil;

use App\Http\Controllers\Controller;
use App\Models\Deal\Deal;
use App\Models\Deal\DealItem;
use App\Models\Deal\DealNote;
use App\Models\Deal\DealFlag;
use App\Models\Deal\DealItemStore;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\Api\Csv\DealExport;
use App\Http\Resources\Api\Csv\CsvResource;
use App\Http\Resources\Api\Csv\Deal\DealCsvResource;
use App\Models\Csv\Csv;
use App\Http\Resources\Traits\ExportTrait;
use Carbon\Carbon;
use App\Exceptions\GeneralException;
use App\Services\Deal\DealExportService;

class DealController extends Controller
{
    public function index()
    {
        $deals = Deal::with(['notes', 'flags', 'dealItems.stores'])->get();

        foreach ($deals as $deal) {
            if ($deal->location && is_string($deal->location) && $this->isJson($deal->location)) {
                $deal->location = json_decode($deal->location);
            }
        }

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
            'location' => 'nullable|array',
            'location.*.label' => 'required|string',
            'location.*.value' => 'required|string',
            'images' => 'nullable|array',
            'images.*.url' => 'nullable|url',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
            'instruction_message' => 'nullable|string',
            'capacity' => 'nullable|integer',
            'maxQuantity' => 'nullable|integer',
            'deal_id' => 'nullable|string|max:36',
            'deal_items' => 'nullable|array',
            'deal_items.*.sku' => 'nullable|string|max:40',
            'deal_items.*.title' => 'nullable|string|max:255',
            'deal_items.*.cost' => 'nullable|numeric',
            'deal_items.*.inventory' => 'nullable|integer',
            'deal_items.*.upc' => 'nullable|string|max:15',
            'deal_items.*.stores' => 'nullable|array',
            'deal_items.*.stores.*.title' => 'required|string|max:255',
            'deal_items.*.stores.*.link' => 'required|url',
            'notes' => 'nullable|array',
            'notes.*.note_title' => 'required|string|max:255',
            'notes.*.note_description' => 'nullable|string',
            'notes.*.is_selected' => 'boolean',
            'flags' => 'nullable|array',
            'flags.*.flag_title' => 'required|string|max:255',
            'flags.*.flag_color' => 'nullable|string|max:7',
            'flags.*.is_selected' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), Response::HTTP_BAD_REQUEST);
        }

        DB::beginTransaction();
        try {
            $dealId = $request->deal_id ?? Str::uuid()->toString();
            $imageUrl = $this->extractImage($request);
            $locationData = $request->location ?? [];
            $locations = json_encode($locationData);

            $deal = Deal::create([
                'deal_id' => $dealId,
                'title' => $request->title,
                'upc' => $request->upc ?? '',
                'model' => $request->model ?? '',
                'cost' => $request->cost,
                'commission' => $request->commission,
                'total' => $request->cost + $request->commission,
                'in_store' => $request->in_store ?? false,
                'active' => $request->active ?? false,
                'on_sale' => $request->on_sale ?? false,
                'location' => $locations,
                'image' => $imageUrl,
                'instruction_message' => $request->instruction_message,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'capacity' => $request->capacity ?? 0,
                'maxQuantity' => $request->maxQuantity ?? 0,
            ]);

            if ($request->has('notes')) {
                $this->attachNotes($deal, $request->notes);
            }

            if ($request->has('flags')) {
                $this->attachFlags($deal, $request->flags);
            }

            if ($request->has('deal_items') && is_array($request->deal_items)) {
                Log::info('Received deal items: ' . json_encode($request->deal_items));
                $this->createDealItemsWithStores($deal, $request->deal_items);
            }

            DB::commit();

            $deal->load(['notes', 'flags', 'dealItems.stores']);
            if ($deal->location && is_string($deal->location) && $this->isJson($deal->location)) {
                $deal->location = json_decode($deal->location);
            }

            return response()->json([
                'code' => 201,
                'status' => 'success',
                'message' => 'Created',
                'result' => $deal
            ], Response::HTTP_CREATED);
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Failed to create deal: ' . $e->getMessage(), ['exception' => $e]);
            return response()->json(['error' => $e->getMessage()], Response::HTTP_BAD_REQUEST);
        }
    }

    public function show($id)
    {
        $deal = Deal::with(['notes', 'flags', 'dealItems.stores'])
            ->where('id', $id)
            ->orWhere('deal_id', $id)
            ->first();

        if (!$deal) {
            return response()->json(['error' => 'Deal not found'], Response::HTTP_NOT_FOUND);
        }

        if ($deal->location && is_string($deal->location) && $this->isJson($deal->location)) {
            $deal->location = json_decode($deal->location);
        }

        return response()->json($deal, Response::HTTP_OK);
    }

    /**
     * @param DealExport $dealList
     * @return CsvResource
     * @throws GeneralException
     */

    // public function export(DealExport $dealList): CsvResource
    // {
            
    //     $resource = new Csv();
    //     $search = !empty($dealList->get('search')) ? ' ' . $dealList->get('search') : '';
    //     $fileName = ExportTrait::removeRestrictedChars(Carbon::now()->format('m-d-Y') . ' Deal list' . $search);
    //     $resource->url = DealCsvResource::exportCSV(
    //         Deal::filter($dealList->all())
    //             ->withAll()
    //             ->byOrder('created_at', null, null)->get(),
    //         $fileName
    //     );
    //     return new CsvResource($resource);
    // }

    public function update(Request $request, $id)
    {
        $deal = Deal::where('id', $id)->orWhere('deal_id', $id)->first();

        if (!$deal) {
            return response()->json(['error' => 'Deal not found'], Response::HTTP_NOT_FOUND);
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
            'location' => 'nullable|array',
            'location.*.label' => 'required|string',
            'location.*.value' => 'required|string',
            'images' => 'nullable|array',
            'images.*.url' => 'nullable|string',
            'instruction_message' => 'nullable|string',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
            'capacity' => 'nullable|integer',
            'maxQuantity' => 'nullable|integer',
            'deal_items' => 'nullable|array',
            'deal_items.*.sku' => 'nullable|string|max:40',
            'deal_items.*.title' => 'nullable|string|max:255',
            'deal_items.*.cost' => 'nullable|numeric',
            'deal_items.*.inventory' => 'nullable|integer',
            'deal_items.*.upc' => 'nullable|string|max:15',
            'deal_items.*.stores' => 'nullable|array',
            'deal_items.*.stores.*.title' => 'required|string|max:255',
            'deal_items.*.stores.*.link' => 'required|url',
            'notes' => 'nullable|array',
            'notes.*.note_title' => 'required|string|max:255',
            'notes.*.note_description' => 'nullable|string',
            'notes.*.is_selected' => 'boolean',
            'flags' => 'nullable|array',
            'flags.*.flag_title' => 'required|string|max:255',
            'flags.*.flag_color' => 'nullable|string|max:7',
            'flags.*.is_selected' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), Response::HTTP_BAD_REQUEST);
        }

        DB::beginTransaction();
        try {
            $updateData = $request->only([
                'title', 'upc', 'model', 'cost', 'commission', 'total',
                'in_store', 'active', 'on_sale', 'instruction_message',
                'start_date', 'end_date', 'capacity', 'maxQuantity'
            ]);

            $imageUrl = $this->extractImage($request);
            if (!empty($imageUrl)) {
                $updateData['image'] = $imageUrl';
            }

            if ($request->has('location')) {
                $updateData['location'] = json_encode($request->location);
            }

            $deal->update($updateData);

            if ($request->has('cost') && ($request->has('commission'))) {
                $deal->deal(['total' => $request->cost + $request->commission]);
            }

            if ($request->has('notes')) {
                $this->attachNotes($deal, $request->notes, true);
            }

            if ($request->has('flags')) {
                $this->attachFlags($deal, $request->flags, true);
            }

            if ($request->has('deal_items') && is_array($request->deal_items)) {
                Log::info('Received deal item payload for update: ' . json_encode($request->deal_items));
                $this->createDealItemsWithStores($deal, $request->deal_items, true);
            }

            DB::commit();

            $deal->load(['notes', 'flags', 'dealItems.stores']);
            if ($deal->location && is_string($deal->location) && $this->isJson($deal->location)) {
                $deal->location = json_decode($deal->location);
            }

            return response()->json($deal, Response::HTTP_OK);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to update deal: ' . $e->getMessage(), ['exception' => $e]);
            return response()->json(['error' => $e->getMessage()], Response::HTTP_BAD_REQUEST);
        }
    }

    public function destroy($id)
    {
        $deal = Deal::where('id', $id)->orWhere('deal_id', $id)->first();

        if (!$deal) {
            return response()->json(['error' => 'Deal not found'], Response::HTTP_NOT_FOUND);
        }

        DB::beginTransaction();
        try {
            DealItemStore::where('deal_id', $deal->deal_id)->delete();
            DealNote::where('deal_id', $deal->deal_id)->delete();
            DealFlag::where('deal_id', $deal->deal_id)->delete();
            DealItem::where('deal_id', $deal->deal_id)->delete();
            $deal->delete();

            DB::commit();
            return response()->json(null, Response::HTTP_NO_CONTENT);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to delete deal: ' . $e->getMessage(), ['exception' => $e]);
            return response()->json(['error' => $e->getMessage()], Response::HTTP_BAD_REQUEST);
        }
    }

    private function isJson($string)
    {
        if (!is_string($string)) {
            return false;
        }
        json_decode($string);
        return json_last_error() === JSON_ERROR_NONE;
    }

    private function extractImage(Request $request)
    {
        $imageUrl = '';
        if ($request->has('images') && is_array($request->images) && count($request->images) > 0) {
            $firstImage = $request->images[0];
            $imageUrl = $firstImage['url'] ?? '';
        }
        return $imageUrl;
    }

    private function attachNotes(Deal $deal, array $notes, bool $clearExisting = false)
    {
        if ($clearExisting) {
            DealNote::where('deal_id', $deal->deal_id)->delete();
        }

        foreach ($notes as $note) {
            DealNote::create([
                'deal_id' => $deal->deal_id,
                'note_title' => $note['note_title'] ?? '',
                'note_description' => $note['note_description'] ?? '',
                'is_selected' => $note['is_selected'] ?? false,
            ]);
        }
    }

    private function attachFlags(Deal $deal, array $flags, bool $clearExisting = false)
    {
        if ($clearExisting) {
            DealFlag::where('deal_id', $deal->deal_id)->delete();
        }

        foreach ($flags as $flag) {
            DealFlag::create([
                'deal_id' => $deal->deal_id,
                'flag_title' => $flag['flag_title'] ?? '',
                'flag_color' => $flag['flag_color'] ?? '',
                'is_selected' => $flag['is_selected'] ?? false,
            ]);
        }
    }

    private function createDealItemsWithStores(Deal $deal, array $dealItems, bool $clearExisting = false)
    {
        if ($clearExisting) {
            DealItemStore::where('deal_id', $deal->deal_id)->delete();
            DealItem::where('deal_id', $deal->deal_id)->delete();
        }

        Log::info('Creating deal items for deal ID: ' . $deal->deal_id);

        foreach ($dealItems as $itemData) {
            $itemId = $itemData['id'] ?? null;
            $upc = $itemData['upc'] ?? null;

            $existingItem = null;
            if ($upc) {
                $existingItem = Item::where('upc', $upc)->first();
            }

            if (!$itemId && !$existingItem) {
                Log::info('Creating new item with UPC: ' . ($upc ?? 'none'));
                $newItem = Item::create([
                    'title' => $itemData['title'] ?? '',
                    'model' => $itemData['model'] ?? '',
                    'upc' => $itemData['upc'] ?? '',
                    'sku' => $itemData['sku'] ?? Str::random(36),
                    'cost' => (int)($itemData['cost'] ?? 0),
                    'inventory' => (int)($itemData['inventory'] ?? 0),
                    'total_cost' => (int)($itemData['totalCost'] ?? 0),
                    'can_be_deleted' => $itemData['canBeDeleted'] ?? true,
                    'double_verify' => $itemData['doubleVerify'] ?? false,
                    'serial_required' => $itemData['serialRequired'] ?? true,
                    'sellercloud_serial_required' => $itemData['sellercloudSerial'] ?? true,
                    'image_link' => $itemData['images'] ?? null,
                    'upc_url' => $itemData['upcLink'] ?? null,
                    'part_number' => $itemData['partNumber'] ?? '',
                    'brand' => $itemData['brand'] ?? '',
                    'asin' => $itemData['asin'] ?? '',
                    'required_serial' => $itemData['requiredSerialLength'] ?? 0,
                    'description' => $itemData['description'] ?? '',
                    'color' => $itemData['color'] ?? '',
                    'dimension' => $itemData['dimension'] ?? '',
                    'weight' => (int)($itemData['weight'] ?? 0),
                    'price' => (int)($itemData['price'] ?? 0),
                    'commission' => (int)($itemData['commission'] ?? 0),
                    'box_quantity' => (int)($itemData['boxQuantity'] ?? 0),
                    'box_weight' => (int)($itemData['boxWeight'] ?? 0),
                    'status' => $itemData['status'] ?? 1,
                    'sync' => $itemData['sync'] ?? true,
                    'receive_by_date' => $itemData['receiveByDate'] ?? null,
                    'created_at' >= now(),
                    'updated_at' => now(),
                    'exists_on' => false,
                    'created_in_re' => false,
                    'sync_status' => 1,
                    'sync_images' => 1,
                    'calculated_cost' => (int)($itemData['cost'] ?? 0),
                ]);
                $itemId = $newItem->id;
            } else if ($existingItem) {
                $itemId = $existingItem->id;
            } else {
                Log::warning('No item ID or existing item found for deal_id: ' . $deal->deal_id . ', skipping deal item');
                continue;
            }

            Log::info('Creating deal item with ID: ' . $itemId);

            $dealItem = DealItem::create([
                'deal_id' => $deal->deal_id,
                'item_id' => $itemId,
                'title' => $itemData['title'] ?? '',
                'model' => $itemData['model'] ?? '',
                'upc' => $itemData['upc'] ?? '',
                'sku' => $itemData['sku'] ?? '',
                'cost' => (int)($itemData['cost'] ?? 0),
                'inventory' => (int)($itemData['inventory'] ?? 0),
                'totalCost' => (int)($itemData['totalCost'] ?? 0),
                'canBeDeleted' => $itemData['canBeDeleted'] ?? true,
                'doubleVerify' => $itemData['doubleVerify'] ?? false,
                'serialRequired' => $itemData['serialRequired'] ?? false,
                'sellercloudSerialRequired' => $itemData['sellercloudSerialRequired'] ?? false,
                'images' => $itemData['images'] ?? null,
                'upcLink' => $itemData['upcLink'] ?? null,
                'partNumber' => $itemData['partNumber'] ?? '',
                'brand' => $itemData['brand'] ?? '',
                'asin' => $itemData['asin'] ?? '',
                'requiredSerialLength' => $itemData['requiredSerialLength'] ?? 0,
                'description' => $itemData['description'] ?? '',
                'color' => $itemData['color'] ?? '',
                'dimension' => $itemData['dimension'] ?? '',
                ' 'weight' => (int)($itemData['weight'] ?? 0),
                'price' => (int)($itemData['price'] ?? 0),
                'calculatedCost' => (int)($itemData['calculatedCost'] ?? 0),
                'calculatedCostAt' => $itemData['calculatedCostAt'] ?? null,
                'commission' => (int)($itemData['commission'] ?? 0),
                'boxQuantity' => (int)($itemData['boxQuantity'] ?? 0),
                'boxWeight' => (int)($itemData['boxWeight'] ?? 0),
                'status' => $itemData['status'] ?? null,
                'sync' => $itemData['sync'] ?? false,
                'receiveByDate' => $itemData['receiveByDate'] ?? null,
                'capacity' => $itemData['capacity'] ?? '',
                'maxQuantity' => $itemData['maxQuantity'] ?? '',
                'is_selected' => $itemData['is_selected'] ?? true,
            ]);

            Log::info('Created deal item ID: ' . $dealItem->id);

            if (isset($itemData['stores']) && is_array($itemData['stores'))) {
                Log::info('Processing stores for deal item ID: ' . $dealItem->id);
                foreach ($itemData['stores'] as $index => $storeData) {
                    try {
                        DealItemStore::create([
                            'deal_item_id' => $dealItem->id,
                            'deal_id' => $deal->deal_id,
                            'item_id' => $itemId,
                            'title' => $storeData['title'] ?? '',
                            'link' => $storeData['link'] ?? '',
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                        Log::info('Created store for deal item_id: ' . $dealItem->id . ', index: ' . $index);
                    } catch (\Exception $e) {
                        Log::error('Failed to create deal item store for deal_item_id: ' . $dealItem->id . ', index: ' . $index . ', error: ' . $e->getMessage());
                        throw $e;
                    }
                }
            }
        }
    }
}