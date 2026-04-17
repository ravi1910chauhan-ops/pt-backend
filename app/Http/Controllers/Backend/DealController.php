<?php

namespace App\Http\Controllers\Backend\Testutil;

use App\Exceptions\GeneralException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Csv\DealExport;
use App\Http\Resources\Api\Csv\CsvResource;
use App\Http\Resources\Api\Csv\Deal\DealCsvResource;
use App\Http\Resources\Api\Deal\DealListResource;
use App\Http\Resources\Traits\ExportTrait;
use App\Models\Csv\Csv;
use App\Models\Deal\Deal;
use App\Models\Deal\DealCommitment;
use App\Models\Deal\DealCommitmentItem;
use App\Services\Image\CreateImageService;
use App\Models\Deal\DealItem;
use App\Models\Deal\DealNote;
use App\Models\Deal\DealFlag;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class DealController extends Controller
{
    public function index(Request $request)
    {
        $commitmentId = $request->query('commitment_id');
        $deals = Deal::with(['notes', 'flags', 'dealItems.commitmentItems'])->get();

        foreach ($deals as $deal) {
            if ($deal->location && is_string($deal->location) && $this->isJson($deal->location)) {
                $deal->location = json_decode($deal->location);
            }

            // Process stores for each deal item
            foreach ($deal->dealItems as $dealItem) {
                if ($dealItem->stores && is_string($dealItem->stores) && $this->isJson($dealItem->stores)) {
                    $dealItem->stores = json_decode($dealItem->stores);
                }

                $dealItem->commit_qty = optional($dealItem->commitmentItems->where('commitment_id', $commitmentId)->first())->commit_qty ?? 0;
            }

            $deal->commitment_id = $commitmentId ?? null;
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
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
            'instruction_message' => 'nullable|string',
            'selectedItems' => 'nullable|array',
            'selectedItems.*' => 'integer|exists:items,id',
            'items' => 'nullable|array',
            'deal_items' => 'nullable|array',
            'deal_items.*.id' => 'nullable|string|uuid',
            'deal_items.*.sku' => 'nullable|string|max:255',
            'deal_items.*.title' => 'nullable|string|max:255',
            'deal_items.*.cost' => 'nullable|numeric',
            'deal_items.*.inventory' => 'nullable|integer',
            'deal_items.*.totalCost' => 'nullable|numeric',
            'deal_items.*.canBeDeleted' => 'nullable|boolean',
            'deal_items.*.doubleVerify' => 'nullable|boolean',
            'deal_items.*.serialRequired' => 'nullable|boolean',
            'deal_items.*.sellercloudSerialRequired' => 'nullable|boolean',
            'deal_items.*.upc' => 'nullable|string|max:15',
            'deal_items.*.model' => 'nullable|string|max:255',
            'deal_items.*.partNumber' => 'nullable|string|max:255',
            'deal_items.*.brand' => 'nullable|string|max:255',
            'deal_items.*.asin' => 'nullable|string|max:255',
            'deal_items.*.requiredSerialLength' => 'nullable|integer',
            'deal_items.*.description' => 'nullable|string',
            'deal_items.*.color' => 'nullable|string|max:255',
            'deal_items.*.dimension' => 'nullable|string|max:255',
            'deal_items.*.weight' => 'nullable|integer',
            'deal_items.*.price' => 'nullable|integer',
            'deal_items.*.calculatedCost' => 'nullable|integer',
            'deal_items.*.commission' => 'nullable|integer',
            'deal_items.*.boxQuantity' => 'nullable|integer',
            'deal_items.*.boxWeight' => 'nullable|integer',
            'deal_items.*.status' => 'nullable|integer',
            'deal_items.*.sync' => 'nullable|boolean',
            'deal_items.*.capacity' => 'nullable|integer',
            'deal_items.*.max_quantity' => 'nullable|integer',
            'deal_items.*.stores' => 'nullable|array',
            'deal_items.*.stores.*.link' => 'nullable|string',
            'deal_items.*.stores.*.title' => 'nullable|string',
            'deal_items.*.commit_qty' => 'nullable|integer|min:0',
            'commitment_id' => 'nullable|integer|exists:deal_commitments,id',
            'commit_items' => 'nullable|array',
            'commit_items.*.deal_item_id' => 'required|integer|exists:items,id',
            'commit_items.*.commit_deal_id' => 'required|string|exists:deal_items,deal_id',
            'commit_items.*.commit_qty' => 'required|integer|min:0',
            'commit_items.*.user_id' => 'nullable|integer|exists:users,uid',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), Response::HTTP_BAD_REQUEST);
        }

        DB::beginTransaction();
        try {
            // Use provided deal_id if available, otherwise generate one
            $dealId = $request->deal_id ?? Str::uuid()->toString();

            // Extract image URL from the images array if it exists
            $imageUrl = $this->extractImageUrlFromRequest($request);

            $locationData = $request->location ?? [];
            $locations = json_encode($locationData);

            $deal = Deal::create([
                'deal_id' => $dealId,
                'title' => $request->title,
                'cost' => $request->cost,
                'upc' => $request->upc ?? '',
                'model' => $request->model ?? '',
                'commission' => $request->commission,
                'total' => $request->total ?? ($request->cost + $request->commission),
                // 'total' => $request->cost + $request->commission,
                'in_store' => $request->in_store ?? false,
                'active' => $request->active ?? false,
                'on_sale' => $request->on_sale ?? false,
                'location' => $locations,
                'image' => $imageUrl,
                'instruction_message' => $request->instruction_message,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
            ]);

            $this->attachNotes($deal, $request->notes ?? []);
            $this->attachFlags($deal, $request->flags ?? []);

            // Handle both selectedItems (existing items) and items (new items in payload)
            if ($request->has('selectedItems')) {
                $this->attachItems($deal, $request->selectedItems);
            }

            // Process items array from the payload
            if ($request->has('items') && is_array($request->items)) {
                $this->createItemsFromPayload($deal, $request->items);
            }

            // Handle deal_items array from the payload
            if ($request->has('deal_items') && is_array($request->deal_items)) {
                $this->createItemsFromPayload($deal, $request->deal_items);
            }

            $commitmentId = $request->commitment_id;
            if ($request->has('commit_items')) {
                if (!$commitmentId) {
                    $commitment = DealCommitment::create([
                        'deal_id' => $deal->deal_id,
                        // 'user_id' => auth()->id(),
                        'user_id' => $request->commit_items[0]['user_id'] ?? auth()->user()->uid ?? 1,
                        'committed_at' => now(),
                        'updated_at' => now(),
                    ]);
                    $commitmentId = $commitment->id;
                }

                // Map item_id to deal_item_id
                $commitItems = collect($request->commit_items)->map(function ($item) use ($deal) {
                    // $matchedDealItem = $deal->dealItems->firstWhere('item_id', $item['item_id']);
                    // $matchedDealItem = $deal->dealItems->firstWhere('item_id', $item['deal_item_id']);
                    
                    $matchedDealItem = $deal->dealItems
                    ->where('deal_id', $item['commit_deal_id'])
                    ->where('item_id', $item['deal_item_id'])
                    ->first();

                    return $matchedDealItem ? [
                        'commit_deal_id' => $matchedDealItem->deal_id,
                        'deal_item_id' => $matchedDealItem->item_id,
                        'commit_qty' => $item['commit_qty'] ?? 0,
                        // 'user_id' => $item['user_id'] ?? auth()->user()->uid : 1,
                        'user_id' => $item['user_id'] ?? (auth()->check() ? auth()->user()->uid : 1),
                    ] : null;
                })->filter()->values()->toArray();

                $this->saveCommitmentQuantities($commitmentId, $commitItems, $deal->deal_id);
            }

            DB::commit();

            $deal->load(['notes', 'flags', 'dealItems.commitmentItems']);

            foreach ($deal->dealItems as $dealItem) {
                if ($dealItem->stores && is_string($dealItem->stores) && $this->isJson($dealItem->stores)) {
                    $dealItem->stores = json_decode($dealItem->stores);
                }
            }

            $deal->commitment_id = $commitmentId ?? null;
            return response()->json($deal, Response::HTTP_CREATED);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Deal creation failed: ' . $e->getMessage(), ['exception' => $e]);
            return response()->json(['error' => $e->getMessage()], Response::HTTP_BAD_REQUEST);
        }
    }

    public function show($id)
    {
        $deal = Deal::with(['notes', 'flags', 'dealItems.commitmentItems'])
            ->where('id', $id)
            ->orWhere('deal_id', $id)
            ->first();

        if (!$deal) {
            return response()->json(['error' => 'Deal not found'], Response::HTTP_NOT_FOUND);
        }

        if ($deal->location && is_string($deal->location) && $this->isJson($deal->location)) {
            $deal->location = json_decode($deal->location);
        }

        $commitmentId = request()->query('commitment_id');
        foreach ($deal->dealItems as $dealItem) {
            if ($dealItem->stores && is_string($dealItem->stores) && $this->isJson($dealItem->stores)) {
                $dealItem->stores = json_decode($dealItem->stores);
            }
            $dealItem->commit_qty = optional($dealItem->commitmentItems->where('commitment_id', $commitmentId)->first())->commit_qty ?? 0;
        }

        $deal->commitment_id = $commitmentId ?? null;
        return response()->json($deal, Response::HTTP_OK);
    }

    public function update(Request $request, $id)
    {
        $deal = Deal::where('id', $id)->first() ?? Deal::where('deal_id', $id)->first();

        if (!$deal) {
            return response()->json(['error' => 'Deal not found'], Response::HTTP_NOT_FOUND);
        }

        $validator = Validator::make($request->all(), [
            'title' => 'string|max:255',
            'sort_order' => 'nullable|integer',
            'cost' => 'numeric',
            'commission' => 'numeric',
            'upc' => 'nullable|string|max:255',
            'model' => 'nullable|string|max:255',
            'in_store' => 'boolean',
            'active' => 'boolean',
            'on_sale' => 'boolean',
            'location' => 'nullable|array',
            'location.*.label' => 'required|string',
            'location.*.value' => 'required|string',
            'images' => 'nullable|array',
            'images.*.id' => 'required|integer',
            'images.*.url' => 'required|url',
            'images.*.resizedUrl' => 'nullable|url',
            'instruction_message' => 'nullable|string',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
            'selectedItems' => 'nullable|array',
            'selectedItems.*' => 'integer|exists:items,id',
            'deal_items' => 'nullable|array',
            'deal_items.*.title' => 'nullable|string|max:255',
            'deal_items.*.upc' => 'nullable|string|max:15',
            'deal_items.*.model' => 'nullable|string|max:255',
            'deal_items.*.capacity' => 'nullable|integer',
            'deal_items.*.max_quantity' => 'nullable|integer',
            'deal_items.*.commit_qty' => 'nullable|integer|min:0',
            'deal_items.*.stores' => 'nullable|array',
            'deal_items.*.stores.*.link' => 'nullable|string',
            'deal_items.*.stores.*.title' => 'nullable|string',
            'commitment_id' => 'nullable|integer|exists:deal_commitments,id',
            'commit_items' => 'nullable|array',
            'commit_items.*.deal_item_id' => 'required|integer|exists:items,id',
            'commit_items.*.commit_deal_id' => 'required|string|exists:deal_items,deal_id',
            'commit_items.*.commit_qty' => 'required|integer|min:0',
            'commit_items.*.user_id' => 'nullable|integer|exists:users,uid',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), Response::HTTP_BAD_REQUEST);
        }

        DB::beginTransaction();
        try {
            // Gather all allowed fields for update
            $updateData = $request->only([
                // 'title', 'upc', 'model', 'cost', 'commission', 'total',
                'title', 'cost', 'commission', 'total',
                'in_store', 'active', 'on_sale', 'instruction_message',
                'start_date', 'end_date', 'sort_order'
            ]);

            // if ($request->has('cost') && $request->has('commission')) {
            //     $updateData['total'] = $request->cost + $request->commission;
            // }

            // Extract image URL from the images array if it exists
            $imageUrl = $this->extractImageUrlFromRequest($request);
            if (!empty($imageUrl)) {
                $updateData['image'] = $imageUrl;
            }

            // Handle location array
            if ($request->has('location')) {
                $locationData = $request->location;
                $updateData['location'] = is_array($locationData) ? json_encode($locationData) : $locationData;
            }

            $deal->update($updateData);

            if ($request->has('notes')) {
                $this->attachNotes($deal, $request->notes, true);
            }

            if ($request->has('flags')) {
                $this->attachFlags($deal, $request->flags, true);
            }

            // Handle both methods for adding items
            if ($request->has('selectedItems')) {
                $this->attachItems($deal, $request->selectedItems, true);
            }

            // Process items array from the payload - clear existing if we're updating
            if ($request->has('items') && is_array($request->items)) {
                $clearExisting = !$request->has('selectedItems');
                $this->createItemsFromPayload($deal, $request->items, $clearExisting);
            }

            // Handle deal_items array from the payload
            if ($request->has('deal_items') && is_array($request->deal_items)) {
                $clearExisting = !$request->has('selectedItems');
                $this->createItemsFromPayload($deal, $request->deal_items, $clearExisting);
            }

            // Reload updated deal items
            $deal->load('dealItems');

            $commitmentId = $request->commitment_id;
            if ($request->has('commit_items')) {
                if (!$commitmentId) {
                    $commitment = DealCommitment::create([
                        'deal_id' => $deal->deal_id,
                        // 'user_id' => auth()->id(),
                        // 'user_id' => $request->commit_items[0]['user_id'] ?? auth()->id(),
                        'user_id' => $request->commit_items[0]['user_id'] ?? auth()->user()->uid ?? 1,
                        'committed_at' => now(),
                        'updated_at' => now(),
                    ]);
                    $commitmentId = $commitment->id;
                }

                $commitItems = collect($request->commit_items)->map(function ($item) use ($deal) {
                    // $matchedDealItem = $deal->dealItems->firstWhere('item_id', $item['item_id']);
                    $matchedDealItem = $deal->dealItems->firstWhere('item_id', $item['deal_item_id']);
                    return $matchedDealItem ? [
                        'commit_deal_id' => $matchedDealItem->deal_id,
                        'deal_item_id' => $matchedDealItem->item_id,
                        'commit_qty' => $item['commit_qty'] ?? 0,
                        // 'user_id' => $item['user_id'] ?? auth()->user()->uid,
                        'user_id' => $item['user_id'] ?? (auth()->check() ? auth()->user()->uid : 1),
                    ] : null;
                })->filter()->values()->toArray();

                $this->saveCommitmentQuantities($commitmentId, $commitItems, $deal->deal_id);
            }

            DB::commit();

            // Reload everything including commitmentItem
            $deal->load(['notes', 'flags', 'dealItems.commitmentItems']);

            // Convert JSON location string back to array if needed
            if ($deal->location && is_string($deal->location) && $this->isJson($deal->location)) {
                $deal->location = json_decode($deal->location);
            }

            // Process stores for each deal item
            foreach ($deal->dealItems as $dealItem) {
                if ($dealItem->stores && is_string($dealItem->stores) && $this->isJson($dealItem->stores)) {
                    $dealItem->stores = json_decode($dealItem->stores);
                }
            }

            $deal->commitment_id = $commitmentId ?? null;
            return response()->json($deal, Response::HTTP_OK);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Deal update failed: ' . $e->getMessage(), ['exception' => $e]);
            return response()->json(['error' => $e->getMessage()], Response::HTTP_BAD_REQUEST);
        }
    }

    public function destroy($id)
    {
        $deal = Deal::where('id', $id)->first();

        if (!$deal) {
            // Fallback to deal_id for backwards compatibility
            $deal = Deal::where('deal_id', $id)->first();

            return response()->json(['error' => 'Deal not found'], Response::HTTP_NOT_FOUND);
        }

        DB::beginTransaction();
        try {
            // Delete related records
            DealNote::where('deal_id', $deal->deal_id)->delete();
            DealFlag::where('deal_id', $deal->deal_id)->delete();
            DealItem::where('deal_id', $deal->deal_id)->delete();
            $deal->delete();

            DB::commit();
            return response()->json(null, Response::HTTP_NO_CONTENT);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Deal deletion failed: ' . $e->getMessage(), ['exception' => $e]);
            return response()->json(['error' => $e->getMessage()], Response::HTTP_BAD_REQUEST);
        }
    }

    public function updateStatus(Request $request, $id)
    {
        Log::info('Updating deal ID ' . $id, $request->all());

        $deal = Deal::findOrFail($id);

        // Only update 'active' if it exists
        if ($request->has('active')) {
            $request->validate([
                'active' => 'boolean',
            ]);
            $deal->active = $request->active;
        }

        // Add any other fields as needed here...
        // $deal->title = $request->title ?? $deal->title;

        $deal->save();
        return response()->json($deal);
    }

    /**
     * @param DealList $dealList
     * @return AnonymousResourceCollection
     */

    public function list(DealList $dealList): AnonymousResourceCollection
    {
        return DealListResource::collection(
            Deal::filter($dealList->all())
                ->withAll()
                ->byOrder('created_at', $dealList->getSortOrder(), $dealList->getSortField())
                ->paginate($dealList->getPerPage())
        );
    }

    /**
     * @param DealExport $dealList
     * @return CsvResource
     * @throws GeneralException
     */

    public function export(DealExport $dealList): CsvResource
    {
        $resource = new Csv();
        $search = !empty($dealList->get('search')) ? ' ' . $dealList->get('search') : '';
        $fileName = ExportTrait::removeRestrictedChars(Carbon::now()->format('m-d-Y') . ' Deal list' . $search);

        // Make sure to load all necessary relationships including dealItems
        $deals = Deal::filter($dealList->all())
            // ->with(['notes', 'flags', 'dealItems'])
            ->with(['notes', 'flags', 'dealItems.commitmentItems'])
            ->orderBy($dealList->getSortField() ?: 'created_at', $dealList->getSortOrder() ?: 'desc')
            ->get();

        // Process each deal to ensure stores data is properly decoded
        $deals->each(function ($deal) {
            // if ($deal->location && is_string($deal->location)) {
            //     $deal->location = json_decode($deal->location, true);
            // }
            $deal->dealItems->each(function ($dealItem) {
                if ($dealItem->stores && is_string($dealItem->stores)) {
                    $dealItem->stores = json_decode($dealItem->stores, true);
                }
            });
        });

        $resource->url = DealCsvResource::exportCSV($deals, $fileName);
        return new CsvResource($resource);
    }

    /**
     * Helper method to check if a string is valid JSON
     * 
     * @param string $string
     * @return bool
     */

    private function isJson($string) {
        if (!is_string($string)) {
            return false;
        }
        json_decode($string);
        return json_last_error() === JSON_ERROR_NONE;
    }

    /**
     * Extract image URL from request
     * 
     * @param Request $request
     * @return string
     */

    private function extractImageUrlFromRequest(Request $request)
    {
        $imageUrl = '';

        // Check if images array exists and has items
        if ($request->has('images') && is_array($request->images) && count($request->images) > 0) {
            // Get the first image from the array
            $firstImage = $request->images[0];

            // Check if it's an object with a url property
            if (is_array($firstImage) && isset($firstImage['url'])) {
                $imageUrl = $firstImage['url'];
            } elseif (is_object($firstImage) && isset($firstImage->url)) {
                $imageUrl = $firstImage->url;
            }
        } elseif ($request->has('image') && !empty($request->image)) {
            // Fallback to the single image field if it exists
            $imageUrl = $request->image;
        }
        return $imageUrl;
    }

    /**
     * Attach notes to a deal
     *
     * @param Deal $deal
     * @param array $notes
     * @param bool $clearExisting
     * @return void
     */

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
                'is_selected' => $note['is_selected'] ?? 0,
            ]);
        }
    }

    /**
     * Attach flags to a deal
     *
     * @param Deal $deal
     * @param array $flags
     * @param bool $clearExisting
     * @return void
     */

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
                'is_selected' => $flag['is_selected'] ?? 0,
            ]);
        }
    }

    /**
     * Attach items to a deal
     *
     * @param Deal $deal
     * @param array $itemIds
     * @param bool $clearExisting
     * @return void
     */

    private function attachItems(Deal $deal, array $itemIds, bool $clearExisting = false)
    {
        if ($clearExisting) {
            DealItem::where('deal_id', $deal->deal_id)->delete();
        }

        foreach ($itemIds as $itemId) {
            $item = Item::find($itemId);
            if ($item) {
                DealItem::create([
                    'deal_id' => $deal->deal_id,
                    'item_id' => $itemId,
                    'title' => $item->title ?? '',
                    'model' => $item->model ?? '',
                    'upc' => $item->upc ?? '',
                    'sku' => $item->sku ?? '',
                    'cost' => $item->cost ?? 0,
                    'inventory' => $item->inventory ?? 0,
                    'totalCost' => $item->total_cost ?? 0,
                    'canBeDeleted' => $item->can_be_deleted ?? true,
                    'doubleVerify' => $item->double_verify ?? false,
                    'serialRequired' => $item->serial_required ?? false,
                    'sellercloudSerialRequired' => $item->sellercloud_serial_required ?? false,
                    'images' => $item->image_link ?? null,
                    'upcLink' => $item->upc_url ?? null,
                    'partNumber' => $item->part_number ?? '',
                    'brand' => $item->brand ?? '',
                    'asin' => $item->asin ?? '',
                    'requiredSerialLength' => $item->required_serial_length ?? 0,
                    'description' => $item->description ?? '',
                    'color' => $item->color ?? '',
                    'dimension' => $item->dimension ?? '',
                    'weight' => $item->weight ?? 0,
                    'price' => $item->price ?? 0,
                    'calculatedCost' => $item->calculated_cost ?? 0,
                    'commission' => $item->commission ?? 0,
                    'boxQuantity' => $item->box_quantity ?? 0,
                    'boxWeight' => $item->box_weight ?? 0,
                    'status' => $item->status ?? null,
                    'sync' => $item->sync ?? false,
                    'receiveByDate' => $item->receive_by_date ?? null,
                    'capacity' => $item->capacity ?? 0,
                    'max_quantity' => $item->maxQuantity ?? 0,
                    'stores' => null,
                    'is_selected' => 1,
                ]);
            }
        }
    }

    /**
     * Create deal items directly from payload items array
     *
     * @param Deal $deal
     * @param array $items
     * @param bool $clearExisting
     * @return void
     */

    private function createItemsFromPayload(Deal $deal, array $items, bool $clearExisting = false)
    {
        if ($clearExisting) {
            DealItem::where('deal_id', $deal->deal_id)->delete();
        }

        foreach ($items as $itemData) {
            // Check if we have a UPC and if an item with that UPC already exists
            $itemId = $itemData['id'] ?? null;
            $upc = $itemData['upc'] ?? null;

            $existingItem = $upc ? Item::where('upc', $upc)->first() : null;

            if (!$itemId && !$existingItem) {
                $newItem = Item::create([
                    'title' => $itemData['title'] ?? '',
                    'model' => $itemData['model'] ?? '',
                    'upc' => $itemData['upc'] ?? '',
                    'sku' => $itemData['sku'] ?? Str::random(8),
                    'capacity' => $itemData['capacity'] ?? 0,
                    'description' => $itemData['description'] ?? null,
                    'cost' => $itemData['cost'] ?? 0,
                    'price' => $itemData['price'] ?? 0,
                    'part_number' => $itemData['partNumber'] ?? null,
                    'brand' => $itemData['brand'] ?? null,
                    'color' => $itemData['color'] ?? null,
                    'dimension' => $itemData['dimension'] ?? null,
                    'weight' => $itemData['weight'] ?? 0,
                    'double_verify' => $itemData['doubleVerify'] ?? false,
                    'serial_required' => $itemData['serialRequired'] ?? false,
                    'sellercloud_serial_required' => $itemData['sellercloudSerialRequired'] ?? false,
                    'status' => $itemData['status'] ?? 1,
                    'inventory' => $itemData['inventory'] ?? $itemData['max_quantity'] ?? 0,
                    'total_cost' => $itemData['totalCost'] ?? 0.00,
                    'commission' => $itemData['commission'] ?? 0.00,
                    'calculated_cost' => $itemData['calculatedCost'] ?? 0.00,
                ]);
                $itemId = $newItem->id;
            } elseif ($existingItem) {
                $itemId = $existingItem->id;
            }

            // Handle stores data - convert array to JSON string for storage
            $storesData = isset($itemData['stores']) && is_array($itemData['stores']) 
                ? json_encode($itemData['stores'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) 
                : null;

            // Create the DealItem with a valid item_id
            DealItem::create([
                'deal_id' => $deal->deal_id,
                'item_id' => $itemId,
                'title' => $itemData['title'] ?? '',
                'model' => $itemData['model'] ?? '',
                'upc' => $itemData['upc'] ?? '',
                'sku' => $itemData['sku'] ?? '',
                'cost' => $itemData['cost'] ?? 0,
                'inventory' => $itemData['inventory'] ?? $itemData['max_quantity'] ?? 0,
                'totalCost' => $itemData['totalCost'] ?? 0.00,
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
                'weight' => $itemData['weight'] ?? 0,
                'price' => $itemData['price'] ?? 0,
                'calculatedCost' => $itemData['calculatedCost'] ?? 0,
                'commission' => $itemData['commission'] ?? 0,
                'boxQuantity' => $itemData['boxQuantity'] ?? 0,
                'boxWeight' => $itemData['boxWeight'] ?? 0,
                'status' => $itemData['status'] ?? 1,
                'sync' => $itemData['sync'] ?? false,
                'receiveByDate' => $itemData['receiveByDate'] ?? null,
                'capacity' => $itemData['capacity'] ?? 0,
                'max_quantity' => $itemData['max_quantity'] ?? 0,
                'commit_qty' => $itemData['commit_qty'] ?? 0,
                'stores' => $storesData,
                'is_selected' => $itemData['is_selected'] ?? 1,
            ]);
        }
    }

    private function saveCommitmentQuantities($commitmentId, $commitItems, $dealId = null)
    {
        foreach ($commitItems as $item) {
            if (!isset($item['deal_item_id'])) {
                Log::warning('Missing deal_item_id in commit_items', ['item' => $item]);
                continue;
            }

            // $dealItem = \App\Models\Deal\DealItem::where('item_id', $item['deal_item_id'])
            //     ->when($dealId, fn($q) => $q->where('deal_id', $dealId))
            //     ->first();

            // $commitDealId = $item['commit_deal_id'] ?? $dealId;
            // $dealItem = \App\Models\Deal\DealItem::where('deal_id', $item['commit_deal_id'])
            //     // ->where('item_id', $item['deal_item_id'])
            //     ->first();

            $dealItem = \App\Models\Deal\DealItem::where([
                'deal_id' => $item['commit_deal_id'],
                'item_id' => $item['deal_item_id']
            ])->first();

            if (!$dealItem) {
                Log::warning('DealItem not found or mismatched', [
                    'deal_item_id' => $item['deal_item_id'],
                    'deal_id' => $dealId,
                ]);
                continue;
            }

            \App\Models\Deal\DealCommitmentItem::updateOrCreate(
                [
                    'deal_item_id' => $dealItem->item_id ?? 0,
                    'commitment_id' => $commitmentId,
                    'commit_deal_id' => $dealItem->deal_id ?? null,
                    'user_id' => $item['user_id'] ?? auth()->user()->uid,
                ],
                [
                    'commit_qty' => $item['commit_qty'] ?? 0,
                    // 'commit_deal_id' => $dealItem->deal_id ?? $dealId,
                ]
            );
        }

        // It Join in User_Profile Table for user_id to first_name and Last_name
        DB::statement("
            UPDATE deal_commitment_items dci
            JOIN users u ON dci.user_id = u.uid
            JOIN user_profiles up ON u.id = up.user_id
            SET dci.first_name = up.first_name,
                dci.last_name = up.last_name
            WHERE dci.commitment_id = ?
        ", [$commitmentId]);
    }

}


// private function saveCommitmentQuantities($commitmentId, $commitItems, $dealId = null)
    // {
    //     foreach ($commitItems as $item) {
    //         if (!isset($item['deal_item_id'])) {
    //             Log::warning('Missing deal_item_id in commit_items', ['item' => $item]);
    //             continue;
    //         }

    //         $dealItem = \App\Models\Deal\DealItem::where('item_id', $item['deal_item_id'])
    //             ->when($dealId, fn($q) => $q->where('deal_id', $dealId))
    //             ->first();

    //         if (!$dealItem) {
    //             Log::warning('DealItem not found or mismatched', [
    //                 'deal_item_id' => $item['deal_item_id'],
    //                 'deal_id' => $dealId,
    //             ]);
    //             continue;
    //         }

    //         \App\Models\Deal\DealCommitmentItem::updateOrCreate(
    //             [
    //                 'deal_item_id' => $dealItem->item_id ?? 0,
    //                 'commitment_id' => $commitmentId,
    //                 'user_id' => $item['user_id'] ?? auth()->user()->uid,
    //             ],
    //             [
    //                 'commit_qty' => $item['commit_qty'] ?? 0,
    //                 // 'user_id' => $item['user_id'],
    //             ]
    //         );

    //     }
    // }
