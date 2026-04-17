<?php

namespace App\Http\Controllers\Api\Inventory;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Inventory\InventoryAdjustmentCreate;
use App\Http\Requests\Api\Inventory\InventoryAdjustmentDelete;
use App\Http\Requests\Api\Inventory\InventoryAdjustmentList;
use App\Http\Requests\Api\Inventory\InventoryAdjustmentUpdate;
use App\Http\Resources\Api\Csv\CsvResource;
use App\Http\Resources\Api\Csv\Inventory\InventoryAdjustmentExportResource;
use App\Http\Resources\Api\Inventory\InventoryAdjustmentResource;
use App\Http\Resources\Api\Inventory\InventoryAdjustmentTotalResource;
use App\Http\Resources\Traits\ExportTrait;
use App\Models\Csv\Csv;
use App\Models\Inventory\InventoryAdjustment;
use App\Services\Inventory\CreateInventoryAdjustmentService;
use App\Services\Inventory\DeleteInventoryAdjustmentService;
use App\Services\Inventory\UpdateInventoryAdjustmentService;
use App\Services\Permissions\RoleService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;

class InventoryAdjustmentController extends Controller
{
    /**
     * @param InventoryAdjustmentList $inventoryAdjustmentList
     * @return AnonymousResourceCollection
     */
    public function list(InventoryAdjustmentList $inventoryAdjustmentList): AnonymousResourceCollection
    {
        $perPage = $inventoryAdjustmentList->get('perPage', Config::get('app.defaultPerPage'));
        return InventoryAdjustmentResource::collection(
            InventoryAdjustment::filter($inventoryAdjustmentList->all())->withAll()
                ->select(DB::raw('inventory_adjustments.*,items.sku as sku, warehouses.warehouse_id as warehouseId'))
                ->leftJoin('warehouses', 'inventory_adjustments.warehouse_id', 'warehouses.id')
                ->leftJoin('items', 'items.id', 'inventory_adjustments.item_id')
                ->byOrder(
                    'id',
                    $inventoryAdjustmentList->getSortOrder(),
                    $inventoryAdjustmentList->getSortField()
                )->paginate($perPage)
        );
    }

    /**
     * @return InventoryAdjustmentTotalResource
     */
    public function total(InventoryAdjustmentList $request): InventoryAdjustmentTotalResource
    {
        return new InventoryAdjustmentTotalResource(InventoryAdjustment::filter($request->all()));
    }

    /**
     * @param InventoryAdjustmentDelete $inventoryAdjustmentDelete
     * @param DeleteInventoryAdjustmentService $deleteInventoryAdjustmentService
     * @return Response
     */
    public function delete(
        InventoryAdjustmentDelete        $inventoryAdjustmentDelete,
        DeleteInventoryAdjustmentService $deleteInventoryAdjustmentService
    ): Response {
        $inventoryAdjustment = InventoryAdjustment::where('id', $inventoryAdjustmentDelete->get('id'))
            ->firstOrFail();

        $deleteInventoryAdjustmentService->delete($inventoryAdjustment);

        return response("", 204);
    }

    /**
     * @param InventoryAdjustment $inventoryAdjustment
     * @param UpdateInventoryAdjustmentService $updateInventoryAdjustmentService
     * @param InventoryAdjustmentUpdate $inventoryAdjustmentUpdate
     * @return InventoryAdjustmentResource
     */
    public function update(
        InventoryAdjustment              $inventoryAdjustment,
        UpdateInventoryAdjustmentService $updateInventoryAdjustmentService,
        InventoryAdjustmentUpdate $inventoryAdjustmentUpdate,
    ): InventoryAdjustmentResource {
        $inventoryAdjustment = $updateInventoryAdjustmentService
            ->update($inventoryAdjustment, $inventoryAdjustmentUpdate->all());

        return new InventoryAdjustmentResource($inventoryAdjustment);
    }

    /**
     * @param CreateInventoryAdjustmentService $createInventoryAdjustmentService
     * @param InventoryAdjustmentCreate $inventoryAdjustmentCreate
     * @return InventoryAdjustmentResource
     */
    public function create(
        CreateInventoryAdjustmentService $createInventoryAdjustmentService,
        InventoryAdjustmentCreate        $inventoryAdjustmentCreate,
    ): InventoryAdjustmentResource {
        $inventoryAdjustment = $createInventoryAdjustmentService->create(
            $inventoryAdjustmentCreate->all(),
            Auth::user()
        );

        return new InventoryAdjustmentResource($inventoryAdjustment);
    }

    /**
     * @param InventoryAdjustmentList $inventoryAdjustmentList
     * @param RoleService $roleService
     * @return CsvResource
     */
    public function export(InventoryAdjustmentList $inventoryAdjustmentList, RoleService $roleService): CsvResource
    {
        $resource = new Csv();
        $request = InventoryAdjustment::filter($inventoryAdjustmentList->all())->withAll()
            ->with(['item', 'warehouse']);

        $inventoryAdjustmentList = $request
            ->select(DB::raw('inventory_adjustments.*,items.sku as sku, warehouses.warehouse_id as warehouseId'))
            ->leftJoin('warehouses', 'inventory_adjustments.warehouse_id', 'warehouses.id')
            ->leftJoin('items', 'items.id', 'inventory_adjustments.item_id')
            ->byOrder(
                'id',
                $inventoryAdjustmentList->getSortOrder(),
                $inventoryAdjustmentList->getSortField()
            );

        $fileName = ExportTrait::removeRestrictedChars(Carbon::now()->format('m-d-Y') . ' Inventory adjustments list');

        $resource->url = InventoryAdjustmentExportResource::exportCSV(
            $inventoryAdjustmentList->get(),
            $fileName
        );

        return new CsvResource($resource);
    }
}
