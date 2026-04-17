<?php

namespace App\Http\Controllers\Api\Item;

namespace App\Http\Controllers\Api\Item;

use App\Exceptions\GeneralException;
use App\Exceptions\MessagesList;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Csv\ItemExport;
use App\Http\Requests\Api\Item\CheckUpc;
use App\Http\Requests\Api\Item\EnableItem;
use App\Http\Requests\Api\Item\ItemCreate;
use App\Http\Requests\Api\Item\ItemDelete;
use App\Http\Requests\Api\Item\ItemList;
use App\Http\Requests\Api\Item\ItemUpdate;
use App\Http\Resources\Api\Csv\CsvResource;
use App\Http\Resources\Api\Csv\Item\ItemCsvResource;
use App\Http\Resources\Api\Item\ItemListResource;
use App\Http\Resources\Api\Item\ItemResource;
use App\Http\Resources\Api\Item\ItemUpcCheckResource;
use App\Http\Resources\Traits\ExportTrait;
use App\Models\Csv\Csv;
use App\Models\Item\Item;
use App\Services\Image\CreateImageService;
use App\Services\Item\CheckUpcService;
use App\Services\Item\CreateItemService;
use App\Services\Item\EnableItemService;
use App\Services\Item\RecalculateItemService;
use App\Services\Item\UpdateItemService;
use App\Services\Pdf\PdfService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class ItemController extends Controller
{
    /**
     * @param CheckUpc $checkUpc
     * @param CheckUpcService $checkUpcService
     * @param CreateImageService $createImageService
     * @return ItemUpcCheckResource
     */
    public function checkUpc(
        CheckUpc $checkUpc,
        CheckUpcService $checkUpcService,
        CreateImageService $createImageService,
        CreateItemService $createItemService
    ): ItemUpcCheckResource {
        $response = $checkUpcService->lookup($checkUpc->get('upc'));

        if ($response && $response['imageUrl'] && $checkUpc->get('withImage')) {
            $uploadedFile = $createImageService->downloadImage($response['imageUrl']);
            if ($uploadedFile) {
                $response['image'] = $createImageService->create(['imageFile' => $uploadedFile]);
            }
        }

        if ($response && $checkUpc->get('generateSku')) {
            $response['sku'] = $createItemService->generateSku(
                (string)$response['model'],
                (string)$response['brand'],
                (string)$response['title'],
                (string)$response['upc']
            );
        }

        return new ItemUpcCheckResource(collect($response));
    }

    /**
     * @param Item $item
     * @param CreateItemService $service
     * @return array
     */
    public function inventory(Item $item, CreateItemService $service): array
    {
        return $service->getWarehouseInventory($item);
    }

    /**
     * Recalculates calculated_cost of the item and
     * updates the date of the calculation in the calculated_cost_at
     */
    public function recalculateCost(Item $item, RecalculateItemService $service): JsonResponse
    {
        $item = $service->updateCalculatedCost($item);
        return (new ItemResource($item))->response()->setStatusCode(201);
    }

    /**
     * @param ItemCreate $itemCreate
     * @param CreateItemService $createItemService
     * @return ItemResource
     */
    public function create(
        ItemCreate $itemCreate,
        CreateItemService $createItemService,
    ): ItemResource {
        $item = $createItemService->create($itemCreate->all());
        if (!$item) {
            abort(404, MessagesList::UPCITEMDB_NOT_FOUND);
        }
        return new ItemResource($item);
    }

    /**
     * @param ItemList $itemList
     * @return AnonymousResourceCollection
     */
    public function list(ItemList $itemList): AnonymousResourceCollection
    {
        return ItemListResource::collection(
            Item::filter($itemList->all())
                ->withAll()
                ->byOrder('created_at', $itemList->getSortOrder(), $itemList->getSortField())
                ->paginate($itemList->getPerPage())
        );
    }

    /**
     * @param ItemExport $itemList
     * @return CsvResource
     * @throws GeneralException
     */
    public function export(ItemExport $itemList): CsvResource
    {
        $resource = new Csv();
        $search = !empty($itemList->get('search')) ? ' ' . $itemList->get('search') : '';
        $fileName = ExportTrait::removeRestrictedChars(Carbon::now()->format('m-d-Y') . ' Item list' . $search);
        $resource->url = ItemCsvResource::exportCSV(
            Item::filter($itemList->all())
                ->withAll()
                ->byOrder('created_at', null, null)->get(),
            $fileName
        );
        return new CsvResource($resource);
    }

    /**
     * @param Item $item
     * @param PdfService $service
     * @return CsvResource
     */
    public function exportBarcode(Item $item, PdfService $service): CsvResource
    {
        $resource = new Csv();
        $resource->url = $service->exportBarcode($item);
        return new CsvResource($resource);
    }

    /**
     * @param Item $item
     * @return ItemResource
     */
    public function view(Item $item): ItemResource
    {
        return new ItemResource($item);
    }

    /**
     * @param EnableItem $enableItem
     * @param EnableItemService $enableItemService
     * @return Response
     */
    public function enableItem(
        EnableItem $enableItem,
        EnableItemService $enableItemService,
    ): Response {
        $item = $this->findItem($enableItem->get('id'));
        $enableItemService->enable($item, $enableItem->get('enable'));

        return response("", 204);
    }

    /**
     * @param ItemDelete $itemDelete
     * @return Response
     */
    public function delete(ItemDelete $itemDelete): Response
    {
        Item::where('id', $itemDelete->get('id'))->delete();

        return response("", 204);
    }

    /**
     * @param Item $item
     * @param UpdateItemService $updateItemService
     * @param ItemUpdate $itemUpdate
     * @return ItemResource
     */
    public function update(
        Item $item,
        UpdateItemService $updateItemService,
        ItemUpdate $itemUpdate,
    ): ItemResource {
        $item = $updateItemService->update($item, $itemUpdate->all());
        return new ItemResource($item);
    }

    /**
     * @param int $id
     * @return Item
     */
    private function findItem(int $id): Item
    {
        $item = Item::where('id', $id)->first();
        if (!$item) {
            abort(404, MessagesList::NOT_FOUND);
        }
        return $item;
    }
}
