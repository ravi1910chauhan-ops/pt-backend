<?php

namespace App\Http\Controllers\Api\Payment;

use App\Exceptions\GeneralException;
use App\Exceptions\MessagesList;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Csv\PaymentExport;
use App\Http\Requests\Api\Payment\PaymentCreate;
use App\Http\Requests\Api\Payment\PaymentList;
use App\Http\Resources\Api\Csv\CsvResource;
use App\Http\Resources\Api\Csv\Payment\PaymentExportResource;
use App\Http\Resources\Api\Payment\BalanceResource;
use App\Http\Resources\Api\Payment\PaymentListResource;
use App\Http\Resources\Api\Payment\PaymentTotalResource;
use App\Http\Resources\Traits\ExportTrait;
use App\Models\Auth\User;
use App\Models\Csv\Csv;
use App\Services\Payment\PaymentService;
use App\Services\Pdf\PdfService;
use App\Services\Xls\XlsService;
use App\Validators\ErrorList;
use Carbon\Carbon;
use App\Http\Requests\Api\Payment\PaymentBalance;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use App\Models\Payment\Payment;
use App\Http\Resources\Api\Payment\PaymentResource;
use App\Helpers\ConstantRoleHelper;
use App\Services\Permissions\RoleService;
use App\Http\Requests\Api\Payment\PaymentUpdate;
use App\Http\Requests\Api\Payment\PaymentChange;
use App\Http\Requests\Api\Payment\PaymentChangeOrderAll;
use App\Http\Requests\Api\Payment\PaymentChangeBulk;
use App\Http\Requests\Api\Payment\PaymentExportBulk;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\Api\FormRequest;

class PaymentController extends Controller
{
    private PaymentService $paymentService;

    /**
     * @param PaymentService $paymentService
     */
    public function __construct(PaymentService $paymentService)
    {
        $this->paymentService = $paymentService;
    }

    /**
     * @return BalanceResource
     */
    public function balance(PaymentBalance $request, RoleService $roleService): BalanceResource
    {
        /** @var User $user */
        $user = Auth::user();
        $isOwnOnly = $roleService->isOwnPermission($user, $request->route()->getName());
        $request = Payment::filter($request->all());

        if ($isOwnOnly) {
            $request->where(['user_id' => $user->id]);
        }

        return new BalanceResource(Auth::user());
    }

    /**
     * @param PaymentCreate $paymentCreate
     * @return PaymentResource
     */
    public function create(PaymentCreate $paymentCreate): PaymentResource
    {
        return new PaymentResource($this->paymentService->create($paymentCreate->all(), Auth::user()));
    }

    /**
     * @param PaymentList $paymentList
     * @param RoleService $roleService
     * @return AnonymousResourceCollection
     */
    public function list(PaymentList $paymentList, RoleService $roleService): AnonymousResourceCollection
    {
        /** @var User $user */
        $user = Auth::user();
        $isOwnOnly = $roleService->isOwnPermission($user, $paymentList->route()->getName());
        $request = Payment::filter($paymentList->all())
            ->with(['user', 'user.profile']);

        if ($isOwnOnly) {
            $request->where(['payments.user_id' => $user->id]);
        }

        $payments = $request->bySearch($paymentList->get('search'))
            ->select(DB::raw('payments.*, users.uid as uid'))
            ->leftJoin('users', 'payments.user_id', 'users.id')
            ->leftJoin('user_profiles', 'users.id', 'user_profiles.user_id')
            ->byOrder('payments.created_at', $paymentList->getSortOrder(), $paymentList->getSortField())
            ->paginate($paymentList->getPerPage());

        return PaymentListResource::collection($payments);
    }

    /**
     * @param Payment $item
     * @param PdfService $service
     * @param XlsService $xlsService
     * @return CsvResource
     */
    public function exportPdfXls(Payment $item, PdfService $service, XlsService $xlsService): CsvResource|Response
    {
        $resource = new Csv();
        if ($item->type == Payment::TYPE_CHECK) {
            $resource->url = $service->exportCheck($item);
        } else if (in_array($item->type, [Payment::TYPE_ECHECK, Payment::TYPE_ACH])) {
            $resource->url = $xlsService->exportPayment($item);
        } else {
            return response(ErrorList::createError(ErrorList::PAYMENT_TYPE_NOT_EXPORTABLE), 422);
        }
        return new CsvResource($resource);
    }

    /**
     * @param PaymentExport $itemList
     * @param RoleService $roleService
     * @return CsvResource
     * @throws GeneralException
     */
    public function export(PaymentExport $itemList, RoleService $roleService): CsvResource
    {
        $resource = new Csv();
        /** @var User $user */
        $user = Auth::user();
        $isOwnOnly = $roleService->isOwnPermission($user, $itemList->route()->getName());
        $request = Payment::filter($itemList->all())->with(['user']);

        if ($isOwnOnly) {
            $request->where(['user_id' => $user->id]);
        }

        $fileName = ExportTrait::removeRestrictedChars($this->getFileName($itemList));

        $resource->url = PaymentExportResource::exportCSV($request
            ->bySearch($itemList->get('search'))
            ->byOrder('created_at', null, null)->get(), $fileName);
        return new CsvResource($resource);
    }

    /**
     * @param Request $request
     * @param RoleService $roleService
     * @return PaymentTotalResource
     */
    public function total(PaymentList $request, RoleService $roleService): PaymentTotalResource
    {
        /** @var User $user */
        $user = Auth::user();
        $isOwnOnly = $roleService->isOwnPermission($user, $request->route()->getName());

        $payments = Payment::filter($request->all())
            ->bySearch($request->get('search'))
            ->select(DB::raw('payments.*, users.uid as uid'))
            ->leftJoin('users', 'payments.user_id', 'users.id');

        if ($isOwnOnly) {
            $payments->where(['user_id' => $user->id]);
        }
        return new PaymentTotalResource($payments);
    }

    public function delete(Payment $item): Response
    {
        $this->paymentService->delete($item);
        return response("", 204);
    }

    /**
     * @param Payment $item
     * @param RoleService $roleService
     * @return PaymentResource
     */
    public function view(Payment $item, RoleService $roleService): PaymentResource
    {
        $this->checkIsOwnPermission($item, $roleService, ConstantRoleHelper::VIEW_PAYMENT);
        return new PaymentResource($item);
    }

    /**
     * @param Payment $item
     * @param PaymentUpdate $receivingUpdate
     * @param PaymentService $service
     * @return PaymentResource
     */
    public function update(Payment $item, PaymentUpdate $receivingUpdate, PaymentService $service): PaymentResource
    {
        return new PaymentResource($service->update($item, $receivingUpdate->all()));
    }

    /**
     * @param Payment $item
     * @param PaymentChange $receivingChange
     * @param PaymentService $service
     * @return PaymentResource
     */
    public function change(Payment $item, PaymentChange $receivingChange, PaymentService $service): PaymentResource
    {
        return new PaymentResource($service->change($item, $receivingChange->all(), $receivingChange));
    }

    /**
     * @param Payment $item
     * @param PaymentService $service
     * @return PaymentResource
     */
    public function changePaymentOrder(Payment $item, PaymentService $service): PaymentResource
    {
        return new PaymentResource($service->changePaymentOrder($item));
    }

    /**
     * @param PaymentChangeOrderAll $request
     * @param PaymentService $service
     * @return Response
     */
    public function changePaymentOrderAll(
        PaymentChangeOrderAll $request,
        PaymentService $service
    ): Response {
        $service->changePaymentOrderAll($request->all());
        return response("", 204);
    }

    /**
     * @param PaymentChangeBulk $request
     * @param PaymentService $service
     * @return Response
     */
    public function changePaymentBulk(
        PaymentChangeBulk $request,
        PaymentService $service
    ): Response {
        $service->changePaymentBulk($request->all());
        return response("", 204);
    }

    /**
     * @param PaymentExport $itemList
     * @param RoleService $roleService
     * @return CsvResource
     * @throws GeneralException
     */
    public function exportPdfBulk(
        PaymentExportBulk $itemList,
        PdfService $pdfService,
        XlsService $xlsService
    ): CsvResource|Response {
        $request = Payment::filter($itemList->all());
        if (!empty($itemList->ids)) {
            $request->whereIn('id', $itemList->ids);
        }
        if (!empty($itemList->type)) {
            $request->where(['type' => $itemList->type]);
        }

        $items = $request->get();
        $resource = new Csv();
        $item = new Payment;
        if (!empty($items) && isset($items[0])) {
            $item = $items[0];
        }
        $fileName = $this->getFileName($itemList);
        if ($item->type == Payment::TYPE_CHECK) {
            $resource->url = $pdfService->exportItemsCheck($items, $fileName);
        } else if (in_array($item->type, [
            Payment::TYPE_ECHECK,
            Payment::TYPE_ACH,
            Payment::TYPE_WIRE,
            Payment::TYPE_QUICK_PAY,
            ])) {
            $resource->url = $xlsService->exportItemsPayment($items, $fileName);
        } else {
            return response(ErrorList::createError(ErrorList::PAYMENT_TYPE_NOT_EXPORTABLE), 422);
        }
        return new CsvResource($resource);
    }

    /**
     * @param FormRequest $request
     * @return string
     */
    public function getFileName(FormRequest $request): string
    {
        $search = !empty($request->get('search')) ? ' ' . $request->get('search') : '';
        $filterByStatus = !empty($request->get('status')) ?
            ' ' . Payment::getStatusName((int)$request->get('status')) : '';
        $filterByType = !empty($request->get('type'))
            ? ' ' . Payment::getTypeName((int)$request->get('type')) : '';
        $dateFilter = explode(',', (string)$request->get('createdDate'));
        if (count($dateFilter) === 1 && !empty($dateFilter[0])) {
            $filterByCreated = ' ' . Carbon::createFromTimestamp($dateFilter[0])->format('m-d-Y');
        } else if (count($dateFilter) === 2) {
            $filterByCreated = ' ' . Carbon::createFromTimestamp($dateFilter[1])->format('m-d-Y');
        } else {
            $filterByCreated = '';
        }

        return Carbon::now()->format('m-d-Y') . ' Payments list ' . $search . $filterByStatus . $filterByType
        . $filterByCreated;
    }
}
