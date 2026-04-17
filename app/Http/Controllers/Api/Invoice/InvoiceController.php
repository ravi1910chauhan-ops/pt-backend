<?php

namespace App\Http\Controllers\Api\Invoice;

use App\Exceptions\GeneralException;
use App\Exceptions\MessagesList;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Csv\InvoiceExport;
use App\Http\Requests\Api\Invoice\InvoiceCreate;
use App\Http\Requests\Api\Invoice\InvoiceDelete;
use App\Http\Requests\Api\Invoice\InvoiceList;
use App\Http\Requests\Api\Invoice\InvoicePackageItems;
use App\Http\Requests\Api\Invoice\InvoiceUpdate;
use App\Http\Resources\Api\Csv\CsvResource;
use App\Http\Resources\Api\Csv\Invoice\InvoiceExportResource;
use App\Http\Resources\Api\Invoice\InvoiceListResource;
use App\Http\Resources\Api\Invoice\InvoiceResource;
use App\Http\Resources\Api\Invoice\InvoiceTotalResource;
use App\Http\Resources\Api\Invoice\PackageItemResource;
use App\Http\Resources\Traits\ExportTrait;
use App\Models\Csv\Csv;
use App\Models\Invoice\Invoice;
use App\Services\Invoice\InvoiceService;
use App\Services\Pdf\PdfService;
use App\Services\Permissions\RoleService;
use Carbon\Carbon;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class InvoiceController extends Controller
{
    /**
     * @param InvoiceList $invoiceListRequest
     * @return AnonymousResourceCollection
     */
    public function list(InvoiceList $invoiceListRequest): AnonymousResourceCollection
    {
        $invoiceList = Invoice::filter($invoiceListRequest->all())
            ->select(DB::raw('invoices.*, warehouses.warehouse_id as warehouseId,
            users.uid as uid'))
            ->leftJoin('warehouses', 'invoices.warehouse_id', 'warehouses.id')
            ->leftJoin('users', 'invoices.buyer_id', 'users.id')
            ->withAll()
            ->bySearch($invoiceListRequest->get('search'))
            ->byOrder('id', $invoiceListRequest->getSortOrder(), $invoiceListRequest->getSortField());
        if ($invoiceListRequest->getPerPage() < 0) {
            return InvoiceListResource::collection($invoiceList->get());
        }
        return InvoiceListResource::collection($invoiceList->paginate($invoiceListRequest->getPerPage()));
    }

    /**
     * @param InvoiceExport $itemList
     * @return CsvResource
     * @throws GeneralException
     */
    public function export(InvoiceExport $itemList): CsvResource
    {
        $resource = new Csv();
        $search = !empty($itemList->get('search')) ? ' ' . $itemList->get('search') : '';
        $fileName = ExportTrait::removeRestrictedChars(Carbon::now()->format('m-d-Y') . ' Invoice list' . $search);

        $query = Invoice::filter($itemList->all());

        $data = $query->select(DB::raw('invoices.*, w.warehouse_id as warehouseId,
            b.uid as uid, c.uid as createdUid,' .
            ' it.sku as item_sku, it.id as item_id' .
            ', it.title as item_title, it.upc as item_upc, it.upc as item_upc' .
            ', iri.price as item_price, ' .
            ' invoices.total_cost as item_total_cost' .
            ', iri.quantity as item_quantity'))
            ->leftJoin('warehouses as w', 'invoices.warehouse_id', 'w.id')
            ->leftJoin('users as b', 'invoices.buyer_id', 'b.id')
            ->leftJoin('users as c', 'invoices.created_by', 'c.id')
            ->leftJoin('invoice_items as iri', 'invoices.id', 'iri.invoice_id')
            ->leftJoin('items as it', 'iri.item_id', 'it.id')
            ->withAll()
            ->bySearch($itemList->get('search'))
            ->byOrder('id', null, null)->get();

        $resource->url = InvoiceExportResource::exportCSV(
            $data,
            $fileName
        );

        return new CsvResource($resource);
    }

    /**
     * @param Invoice $item
     * @param PdfService $service
     * @return CsvResource
     */
    public function exportPdf(Invoice $item, PdfService $service): CsvResource
    {
        $resource = new Csv();
        $resource->url = $service->exportInvoice($item);
        return new CsvResource($resource);
    }

    /**
     * @param Invoice $item
     * @param PdfService $service
     * @return CsvResource
     */
    public function exportPackageSlip(Invoice $item, PdfService $service): CsvResource
    {
        $resource = new Csv();
        $resource->url = $service->exportPackageSlip($item);
        return new CsvResource($resource);
    }

    /**
     * @param type $id
     * @return InvoiceResource
     */
    public function view($id): InvoiceResource
    {
        return new InvoiceResource($this->findInvoice((int)$id));
    }

    /**
     * @param InvoiceCreate $invoiceCreate
     * @param InvoiceService $service
     * @return InvoiceResource
     * @throws GeneralException
     */
    public function create(InvoiceCreate $invoiceCreate, InvoiceService $service): InvoiceResource
    {
        return new InvoiceResource($service->create($invoiceCreate->all(), Auth::user()));
    }

    /**
     * @param Invoice $item
     * @param InvoiceUpdate $invoiceUpdate
     * @param InvoiceService $service
     * @return InvoiceResource
     */
    public function update(Invoice $item, InvoiceUpdate $invoiceUpdate, InvoiceService $service): InvoiceResource
    {
        return new InvoiceResource($service->update($item, $invoiceUpdate->all()));
    }

    /**
     * @param int $id
     * @return Invoice
     */
    private function findInvoice(int $id): Invoice
    {
        $invoice = Invoice::where('id', $id)->first();
        if (!$invoice) {
            abort(404, MessagesList::NOT_FOUND);
        }
        return $invoice;
    }

    /**
     * Delete invoice action
     */
    public function delete(InvoiceDelete $invoiceDelete, InvoiceService $service): Response
    {
        $item = Invoice::where('id', $invoiceDelete->get('id'))->firstOrFail();

        $service->delete($item);

        return response("", 204);
    }

    /**
     * @param Request $request
     * @param RoleService $roleService
     * @return InvoiceTotalResource
     */
    public function total(InvoiceList $request, RoleService $roleService): InvoiceTotalResource
    {
        /** @var User $user */
        $user = Auth::user();
        $isOwnOnly = $roleService->isOwnPermission($user, $request->route()->getName());

        $invoices = Invoice::filter($request->all())
            ->bySearch($request->get('search'))
            ->select(DB::raw('invoices.*, users.uid as uid'))
            ->leftJoin('users', 'invoices.buyer_id', 'users.id');

        if ($isOwnOnly) {
            $invoices->where(['buyer_id' => $user->id]);
        }
        return new InvoiceTotalResource($invoices);
    }

    /**
     * @param Receipt $item
     * @param ReceiptService $service
     * @return AnonymousResourceCollection
     */
    public function packageItems(
        Invoice             $item,
        InvoiceService      $service,
        InvoicePackageItems $invoicePackageItems
    ): AnonymousResourceCollection {
        /** @var User $user */
        $user = Auth::user();
        if (($user->isReciver() && $item->created_by != $user->id) ||
            ($user->isBuyer() && $item->buyer_id != $user->id)) {
            abort(403, MessagesList::FORBIDDEN);
        }

        $packageItems = $service->getPackageItems($item, $invoicePackageItems);

        if (!$packageItems) {
            abort(404, MessagesList::NOT_FOUND);
        }

        return PackageItemResource::collection($packageItems);
    }
}
