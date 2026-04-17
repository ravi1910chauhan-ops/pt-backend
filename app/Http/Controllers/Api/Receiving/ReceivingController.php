<?php

namespace App\Http\Controllers\Api\Receiving;

use App\Exceptions\GeneralException;
use App\Exceptions\MessagesList;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Csv\ReceivingExport;
use App\Http\Requests\Api\Receiving\ReceivingCreate;
use App\Http\Requests\Api\Receiving\ReceivingDelete;
use App\Http\Requests\Api\Receiving\ReceivingList;
use App\Http\Requests\Api\Receiving\ReceivingPackageItems;
use App\Http\Requests\Api\Receiving\ReceivingSwitch;
use App\Http\Requests\Api\Receiving\ReceivingUpdate;
use App\Http\Resources\Api\Csv\CsvResource;
use App\Http\Resources\Api\Csv\Receipt\ReceiptExportResource;
use App\Http\Resources\Api\Receipt\ReceiptListResource;
use App\Http\Resources\Api\Receipt\ReceiptResource;
use App\Http\Resources\Api\Receipt\ReceiptTotalResource;
use App\Http\Resources\Api\TrackingNumber\PackageItemResource;
use App\Http\Resources\Traits\ExportTrait;
use App\Models\Auth\User;
use App\Models\Csv\Csv;
use App\Models\Receipt\Receipt;
use App\Services\Pdf\PdfService;
use App\Services\Permissions\RoleService;
use App\Services\Receipt\CreateReceiptService;
use App\Services\Receipt\DeleteReceiptService;
use App\Services\Receipt\ReceiptService;
use App\Services\Receipt\UpdateReceiptService;
use App\Services\Xls\XlsService;
use Carbon\Carbon;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ReceivingController extends Controller
{
    public function create(ReceivingCreate $receivingCreate, CreateReceiptService $service): ReceiptResource
    {
        return new ReceiptResource($service->create($receivingCreate->all(), Auth::user()));
    }

    public function update(
        Receipt $item,
        ReceivingUpdate $receivingUpdate,
        UpdateReceiptService $service
    ): ReceiptResource {
        $result = new ReceiptResource($service->update($item, $receivingUpdate->all(), Auth::user()));
        return $result;
    }

    /**
     * @param ReceivingList $itemList
     * @param RoleService $roleService
     * @return AnonymousResourceCollection
     */
    public function list(ReceivingList $itemList, RoleService $roleService): AnonymousResourceCollection
    {
        /** @var User $user */
        $user = Auth::user();
        $isOwnOnly = $roleService->isOwnPermission($user, $itemList->route()->getName());
        $query = Receipt::filter($itemList->all());
        if ($isOwnOnly) {
            $query->where(['buyer_id' => $user->id]);
        }
        $query = $query->select(DB::raw('receipts.*'));

        if ($itemList->getRequestSortKey() == 'createdBy') {
            $query->addSelect('c.uid as createdUid')->leftJoin('users as c', 'receipts.created_by', 'c.id');
        }
        if ($itemList->getRequestSortKey() == 'buyer') {
            $query->addSelect('b.uid as uid')->leftJoin('users as b', 'receipts.buyer_id', 'b.id');
        }
        if ($itemList->getRequestSortKey() == 'warehouseId') {
            $query->addSelect('w.warehouse_id as warehouseId')
                ->leftJoin('warehouses as w', 'receipts.warehouse_id', 'w.id');
        }

        $items = $query->withAll()
            ->bySearch($itemList->get('search'))
            ->byOrder('id', $itemList->getSortOrder(), $itemList->getSortField())
            ->paginate($itemList->getPerPage());
        return ReceiptListResource::collection($items);
    }

    /**
     * @param ReceivingExport $itemList
     * @param RoleService $roleService
     * @return CsvResource
     * @throws GeneralException
     */
    // public function export(ReceivingExport $itemList, RoleService $roleService): CsvResource
    // {
    //     $resource = new Csv();
    //     /** @var User $user */
    //     $user = Auth::user();
    //     $isOwnOnly = $roleService->isOwnPermission($user, $itemList->route()->getName());
    //     $query = Receipt::filter($itemList->all());
    //     if ($isOwnOnly) {
    //         $query->where(['buyer_id' => $user->id]);
    //     }

    //     $search = !empty($itemList->get('search')) ? ' ' . $itemList->get('search') : '';
    //     $fileName = ExportTrait::removeRestrictedChars(Carbon::now()->format('m-d-Y') . ' Receiving list' . $search);

    //     $data = $query->select(DB::raw('receipts.*, w.warehouse_id as warehouseId,
    //         b.uid as uid, c.uid as createdUid,' .
    //         ' it.sku as item_sku, it.id as item_id' .
    //         ', it.title as item_title, it.upc as item_upc, it.upc as item_upc' .
    //         ', ri.cost as item_cost, ri.commission as item_commission,' .
    //         ' ri.total_cost as item_total_cost' .
    //         ', ri.received_qty as item_quantity'))
    //         ->leftJoin('warehouses as w', 'receipts.warehouse_id', 'w.id')
    //         ->leftJoin('users as b', 'receipts.buyer_id', 'b.id')
    //         ->leftJoin('users as c', 'receipts.created_by', 'c.id')
    //         ->leftJoin('receipt_items as ri', 'receipts.id', 'ri.receipt_id')
    //         ->leftJoin('items as it', 'ri.item_id', 'it.id')
    //         ->withAll()
    //         ->bySearch($itemList->get('search'))
    //         ->byOrder('id', null, null)->get();

    //     $resource->url = ReceiptExportResource::exportCSV(
    //         $data,
    //         $fileName
    //     );
    //     return new CsvResource($resource);
    // }

    public function export(ReceivingExport $itemList, RoleService $roleService): CsvResource
    {
        $resource = new Csv();
        /** @var User $user */
        $user = Auth::user();
        $isOwnOnly = $roleService->isOwnPermission($user, $itemList->route()->getName());
        $query = Receipt::filter($itemList->all());
        if ($isOwnOnly) {
            $query->where(['buyer_id' => $user->id]);
        }

        $search = !empty($itemList->get('search')) ? ' ' . $itemList->get('search') : '';
        $fileName = ExportTrait::removeRestrictedChars(Carbon::now()->format('m-d-Y') . ' Receiving list' . $search);

        $data = $query->select(DB::raw("
            receipts.*, 
            w.warehouse_id as warehouseId,
            b.uid as uid, 
            c.uid as createdUid,
            
            it.sku as item_sku, 
            it.id as item_id,
            it.title as item_title, 
            it.upc as item_upc,
            ri.cost as item_cost, 
            ri.commission as item_commission,
            ri.total_cost as item_total_cost,
            ri.received_qty as item_quantity,
            
            d.id as deal_id,
            d.title as deal_title,
            rd.image as deal_image,
            rd.cost as deal_cost,
            rd.commission as deal_commission,
            rd.created_at as deal_created_at
        "))
        ->leftJoin('warehouses as w', 'receipts.warehouse_id', 'w.id')
        ->leftJoin('users as b', 'receipts.buyer_id', 'b.id')
        ->leftJoin('users as c', 'receipts.created_by', 'c.id')

        ->leftJoin('receipt_items as ri', 'receipts.id', 'ri.receipt_id')
        ->leftJoin('items as it', 'ri.item_id', 'it.id')

        ->leftJoin('receipt_deals as rd', 'receipts.id', 'rd.receipt_id')
        ->leftJoin('deals as d', 'rd.deal_id', 'd.id')

        ->withAll()
        ->bySearch($itemList->get('search'))
        ->byOrder('id', null, null)
        ->get();

        $resource->url = ReceiptExportResource::exportCSV(
            $data,
            $fileName
        );
        return new CsvResource($resource);
    }

    /**
     * @param Receipt $item
     * @return ReceiptResource
     */
    public function view(Receipt $item): ReceiptResource
    {
        return new ReceiptResource($item);
    }

    /**
     * @param Receipt $item
     * @param PdfService $service
     * @return CsvResource
     */
    public function exportPdf(Receipt $item, PdfService $service): CsvResource
    {
        $resource = new Csv();
        $resource->url = $service->exportReceipt($item);
        return new CsvResource($resource);
    }

    /**
     * @param ReceivingExport $request
     * @param XlsService $xlsService
     * @return CsvResource
     */
    public function exportXls(ReceivingExport $request, XlsService $xlsService): CsvResource
    {
        $resource = new Csv();
        $query = Receipt::filter($request->all());
        $fileName = ExportTrait::removeRestrictedChars(Carbon::now()->format('m-d-Y') . ' Receiving list');
        $resource->url = $xlsService->exportReceivings(
            $query->select(DB::raw('receipts.*, w.warehouse_id as warehouseId,
            b.uid as uid, c.uid as createdUid'))
                ->leftJoin('warehouses as w', 'receipts.warehouse_id', 'w.id')
                ->leftJoin('users as b', 'receipts.buyer_id', 'b.id')
                ->leftJoin('users as c', 'receipts.created_by', 'c.id')
                ->withAll()
                ->bySearch($request->get('search'))
                ->byOrder('id', null, null)->get(),
            $fileName
        );
        return new CsvResource($resource);
    }

    /**
     * @param Receipt $item
     * @param ReceiptService $service
     * @return ReceiptResource
     */
    public function switch(Receipt $item, ReceivingSwitch $receivingSwitch, ReceiptService $service): ReceiptResource
    {
        // TODO: Check seams that this enpoint is not used on frontend and can be removed
        return new ReceiptResource($service->voidActive($item, $receivingSwitch->all()));
    }

    /**
     * @param Receipt $item
     * @param ReceiptService $service
     * @return AnonymousResourceCollection
     */
    public function packageItems(
        Receipt $item,
        ReceiptService $service,
        RoleService $roleService,
        ReceivingPackageItems $receivingPackageItems
    ): AnonymousResourceCollection {
        /** @var User $user */
        $user = Auth::user();
        if (($user->isReciver() && $item->created_by != $user->id) ||
            ($user->isBuyer() && $item->buyer_id != $user->id)) {
            abort(403, MessagesList::FORBIDDEN);
        }

        $packageItems = $service->getPackageItems($item, $receivingPackageItems);

        if (!$packageItems) {
            abort(404, MessagesList::NOT_FOUND);
        }

        return PackageItemResource::collection($packageItems);
    }

    /**
     * @param ReceivingDelete $receivingDelete
     * @param RoleService $roleService
     * @return Response
     */
    public function delete(ReceivingDelete $receivingDelete, DeleteReceiptService $receiptService): Response
    {
        $receipt = Receipt::where('id', $receivingDelete->get('id'))->firstOrFail();

        $receiptService->delete($receipt);

        return response("", 204);
    }

    public function total(ReceivingList $request, RoleService $roleService): ReceiptTotalResource
    {
        /** @var User $user */
        $user = Auth::user();
        $isOwnOnly = $roleService->isOwnPermission($user, $request->route()->getName());

        $receivings = Receipt::filter($request->all())
            ->bySearch($request->get('search'))
            ->select(DB::raw('receipts.*, users.uid as uid'))
            ->leftJoin('users', 'receipts.buyer_id', 'users.id');

        if ($isOwnOnly) {
            $receivings->where(['buyer_id' => $user->id]);
        }
        return new ReceiptTotalResource($receivings);
    }
}
