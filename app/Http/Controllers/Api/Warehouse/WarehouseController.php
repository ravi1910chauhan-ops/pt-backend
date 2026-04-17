<?php

namespace App\Http\Controllers\Api\Warehouse;

use App\Exceptions\GeneralException;
use App\Exceptions\MessagesList;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Warehouse\EnableWarehouse;
use App\Http\Requests\Api\Warehouse\WarehouseCreate;
use App\Http\Requests\Api\Warehouse\WarehouseInventory;
use App\Http\Requests\Api\Warehouse\WarehouseList;
use App\Http\Requests\Api\Warehouse\WarehouseUpdate;
use App\Http\Resources\Api\Csv\CsvResource;
use App\Http\Resources\Api\Csv\Warehouse\InventoryExportResource;
use App\Http\Resources\Api\Warehouse\WarehouseInventoryResource;
use App\Http\Resources\Api\Warehouse\WarehouseResource;
use App\Models\Csv\Csv;
use App\Models\Warehouse\Warehouse;
use App\Services\Warehouse\CreateWarehouseService;
use App\Services\Warehouse\EnableWarehouseService;
use App\Services\Warehouse\UpdateWarehouseService;
use Carbon\Carbon;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use App\Http\Requests\Api\Warehouse\WarehouseDelete;

class WarehouseController extends Controller
{

    /**
     * @param WarehouseList $warehouseListRequest
     * @return AnonymousResourceCollection
     */
    public function list(WarehouseList $warehouseListRequest): AnonymousResourceCollection
    {
        $warehouseList = Warehouse::filter($warehouseListRequest->all())
            ->byOrder('warehouse_id', $warehouseListRequest->getSortOrder(), $warehouseListRequest->getSortField());
        if ($warehouseListRequest->getPerPage() < 0) {
            return WarehouseResource::collection($warehouseList->get());
        }
        return WarehouseResource::collection($warehouseList->paginate($warehouseListRequest->getPerPage()));
    }

    /**
     * @param $id
     * @return WarehouseResource
     */
    public function view($id): WarehouseResource
    {
        $warehouse = $this->findWarehouse((int)$id);
        return new WarehouseResource($warehouse);
    }

    /**
     * @param $id
     * @param UpdateWarehouseService $updateWarehouseService
     * @param WarehouseUpdate $warehouseUpdate
     * @return WarehouseResource
     */
    public function update(
        Warehouse $warehouse,
        UpdateWarehouseService $updateWarehouseService,
        WarehouseUpdate $warehouseUpdate
    ): WarehouseResource {
        $warehouse = $updateWarehouseService->update($warehouse, $warehouseUpdate->all());
        return new WarehouseResource($warehouse);
    }

    /**
     * @param WarehouseCreate $warehouseCreate
     * @param CreateWarehouseService $createWarehouseService
     * @return WarehouseResource
     */
    public function create(
        WarehouseCreate $warehouseCreate,
        CreateWarehouseService $createWarehouseService
    ): WarehouseResource {
        $warehouse = $createWarehouseService->create($warehouseCreate->all());

        return new WarehouseResource($warehouse);
    }

    /**
     * @param WarehouseDelete $warehouseDelete
     * @return Response
     */
    public function delete(WarehouseDelete $warehouseDelete): Response
    {
        Warehouse::where('id', $warehouseDelete->get('id'))->delete();

        return response("", 204);
    }

    /**
     * @param Warehouse $warehouse
     * @param WarehouseInventory $request
     * @return AnonymousResourceCollection
     */
    public function inventory(Warehouse $warehouse, WarehouseInventory $request): AnonymousResourceCollection
    {
        $items = $warehouse->prepareItemsQuery($request);
        return WarehouseInventoryResource::collection($items->paginate($request->getPerPage()));
    }

    /**
     * @param Warehouse $warehouse
     * @param WarehouseInventory $request
     * @return CsvResource
     * @throws GeneralException
     */
    public function exportInventory(Warehouse $warehouse, WarehouseInventory $request): CsvResource
    {
        $resource = new Csv();
        $search = !empty($request->get('search')) ? ' ' . $request->get('search') : '';
        $fileName = Carbon::now()->format('m-d-Y') . ' ' . $warehouse->warehouse_id . ' Inventory' . $search;
        $resource->url = InventoryExportResource::exportCSV($warehouse->prepareItemsQuery($request)->get(), $fileName);
        return new CsvResource($resource);
    }

    /**
     * @param EnableWarehouse $enableWarehouse
     * @return Response
     */
    public function enableWarehouse(
        EnableWarehouse $enableWarehouse,
        EnableWarehouseService $enableWarehouseService
    ): Response {
        $warehouse = $this->findWarehouse($enableWarehouse->get('id'));
        $enableWarehouseService->enable($warehouse, $enableWarehouse->get('enable'));

        return response("", 204);
    }

    /**
     * @param int $id
     * @return Warehouse
     */
    private function findWarehouse(int $id): Warehouse
    {
        $warehouse = Warehouse::where('id', $id)->first();
        if (!$warehouse) {
            abort(404, MessagesList::NOT_FOUND);
        }
        return $warehouse;
    }
}
