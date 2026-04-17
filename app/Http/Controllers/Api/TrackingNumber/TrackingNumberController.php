<?php

namespace App\Http\Controllers\Api\TrackingNumber;

use App\Exceptions\GeneralException;
use App\Exceptions\MessagesList;
use App\Helpers\ConstantHelper;
use App\Helpers\ConstantRoleHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Csv\TrackingNumberExport;
use App\Http\Requests\Api\TrackingNumber\PackageItemsList;
use App\Http\Requests\Api\TrackingNumber\RejectTrackingNumber;
use App\Http\Requests\Api\TrackingNumber\TrackingNumberCreate;
use App\Http\Requests\Api\TrackingNumber\TrackingNumberDelete;
use App\Http\Requests\Api\TrackingNumber\TrackingNumberList;
use App\Http\Requests\Api\TrackingNumber\TrackingNumberUpdate;
use App\Http\Resources\Api\Csv\CsvResource;
use App\Http\Resources\Api\Csv\TrackingNumber\TrackingNumberExportResource;
use App\Http\Resources\Api\TrackingNumber\PackageItemResource;
use App\Http\Resources\Api\TrackingNumber\TrackingNumberResource;
use App\Http\Resources\Api\TrackingNumber\TrackingNumberTotalResource;
use App\Http\Resources\Traits\ExportTrait;
use App\Models\Auth\User;
use App\Models\Csv\Csv;
use App\Models\Receipt\Receipt;
use App\Models\TrackingNumber\TrackingNumber;
use App\Services\Permissions\RoleService;
use App\Services\TrackingMore\TrackingMore;
use App\Services\TrackingNumber\CreateTrackingNumberService;
use App\Services\TrackingNumber\RejectTrackingNumberService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TrackingNumberController extends Controller
{
    /**
     * @param TrackingNumberList $itemList
     * @param RoleService $roleService
     * @return AnonymousResourceCollection
     */
    public function list(TrackingNumberList $itemList, RoleService $roleService): AnonymousResourceCollection
    {
        /** @var User $user */
        $user = Auth::user();
        $isOwnOnly = $roleService->isOwnPermission($user, $itemList->route()->getName());
        $request = TrackingNumber::filter($itemList->all())->withAll();
        if ($isOwnOnly) {
            $request->where(['tracking_numbers.buyer_id' => $user->id]);
        }
        $query = $request->byCreated((bool)$itemList->get('showAll'))
            ->select(DB::raw('tracking_numbers.*, users.uid as uid'))
            ->leftJoin('users', 'tracking_numbers.buyer_id', 'users.id');

        // join receipt if there is a sort by receieved date
        if ($itemList->getRequestSortKey() == 'receivedDate') {
            $query->leftJoin('receipts as receipts', function ($join) {
                $join->on('receipts.id', '=', 'tracking_numbers.receipt_id');
                $join->on('receipts.receipt_type', '=', DB::raw(Receipt::RECEIPT_TYPE_RECEIVING));
            });
        }

        $items = $query->bySearch($itemList->get('search'))
            ->byOrder('id', $itemList->getSortOrder(), $itemList->getSortField())
            ->paginate($itemList->getPerPage());
        return TrackingNumberResource::collection($items);
    }

    /**
     * @param TrackingNumber $item
     * @param RoleService $roleService
     * @return TrackingNumberResource
     */
    public function view(TrackingNumber $item, RoleService $roleService): TrackingNumberResource
    {
        $this->checkIsOwnPermission($item, $roleService, ConstantRoleHelper::VIEW_TRACKING_NUMBER);
        return new TrackingNumberResource($item);
    }

    /**
     * @param TrackingNumberDelete $trackingNumberDelete
     * @param RoleService $roleService
     * @param CreateTrackingNumberService $service
     * @return Response
     * @throws GeneralException
     */
    public function delete(
        TrackingNumberDelete $trackingNumberDelete,
        RoleService $roleService,
        CreateTrackingNumberService $service
    ): Response {
        $item = TrackingNumber::where('id', $trackingNumberDelete->get('id'))->firstOrFail();
        $this->checkIsOwnPermission($item, $roleService, ConstantRoleHelper::DELETE_TRACKING_NUMBER);
        if (!$service->delete($item)) {
            throw new GeneralException(__('exceptions.common.not_deleted', ['name' => 'Tracking number']));
        }

        return response("", 204);
    }

    /**
     * @param RejectTrackingNumber $rejectTrackingNumber
     * @param RejectTrackingNumberService $rejectTrackingNumberService
     * @return Response
     */
    public function reject(
        RejectTrackingNumber $rejectTrackingNumber,
        RejectTrackingNumberService $rejectTrackingNumberService
    ): Response {
        $model = $this->findModel($rejectTrackingNumber->get('id'));
        $rejectTrackingNumberService->reject($model, $rejectTrackingNumber->get('reject'));

        return response("", 204);
    }

    /**
     * @param Request $request
     * @param RoleService $roleService
     * @return TrackingNumberTotalResource
     */
    public function total(Request $request, RoleService $roleService): TrackingNumberTotalResource
    {
        /** @var User $user */
        $user = Auth::user();
        $isOwnOnly = $roleService->isOwnPermission($user, $request->route()->getName());

        $trackingNumbers = TrackingNumber::filter($request->all())->byCreated((bool)$request->get('showAll'));

        if ($isOwnOnly) {
            $trackingNumbers->where(['buyer_id' => $user->id]);
        }

        return new TrackingNumberTotalResource($trackingNumbers);
    }

    /**
     * @param int $id
     * @return TrackingNumber
     */
    private function findModel(int $id): TrackingNumber
    {
        $model = TrackingNumber::where('id', $id)->first();
        if (!$model) {
            abort(404, MessagesList::NOT_FOUND);
        }
        return $model;
    }

    /**
     * @param TrackingNumberCreate $request
     * @param CreateTrackingNumberService $service
     * @param TrackingMore $trackingMore
     * @return array|TrackingNumberResource
     */
    public function create(
        TrackingNumberCreate $request,
        CreateTrackingNumberService $service,
        TrackingMore $trackingMore
    ): array|TrackingNumberResource {
        /** @var User $user */
        $user = Auth::user();
        if ($request->get('isReceipt')) {
            $trackingNumbers = TrackingNumber::query()
                ->whereIn(
                    'tracking_number',
                    array_filter(explode(',', $request->get('trackingNumber')))
                )->get();

            if (count($trackingNumbers) > 0) {
                $result = [
                    ConstantHelper::RESPONSE_ALIAS_CREATED => [],
                    ConstantHelper::RESPONSE_ALIAS_ERRORS => [],
                ];
                foreach ($trackingNumbers as $trackingNumber) {
                    $result[ConstantHelper::RESPONSE_ALIAS_CREATED][] = new TrackingNumberResource($trackingNumber);
                }

                return $result;
            }
        }

        return $service->create($request, $user, $trackingMore);
    }

    /**
     * @param TrackingNumber $item
     * @param CreateTrackingNumberService $service
     * @param TrackingNumberUpdate $trackingNumberUpdate
     * @param TrackingMore $trackingMore
     * @return TrackingNumberResource
     */
    public function update(
        TrackingNumber              $item,
        CreateTrackingNumberService $service,
        TrackingNumberUpdate        $trackingNumberUpdate,
        TrackingMore                $trackingMore
    ): TrackingNumberResource {
        $trackingNumber = $service->update($item, $trackingNumberUpdate->all(), $trackingMore);
        return new TrackingNumberResource($trackingNumber);
    }

    /**
     * @param TrackingNumber $item
     * @param CreateTrackingNumberService $service
     * @param PackageItemsList $packageItemsList
     * @return AnonymousResourceCollection
     */
    public function packageItems(
        TrackingNumber              $item,
        CreateTrackingNumberService $service,
        PackageItemsList            $packageItemsList
    ): AnonymousResourceCollection {
        if (Auth::user()->role_id == User::ROLE_BUYER && $item->buyer_id != Auth::id()) {
            abort(403, MessagesList::FORBIDDEN);
        }

        $packageItems = $service->getPackageItems($item, $packageItemsList);

        return PackageItemResource::collection($packageItems);
    }

    /**
     * @param TrackingNumberExport $itemList
     * @return CsvResource
     * @throws GeneralException
     */
    public function export(TrackingNumberExport $itemList, RoleService $roleService): CsvResource
    {
        $resource = new Csv();
        /** @var User $user */
        $user = Auth::user();
        $isOwnOnly = $roleService->isOwnPermission($user, $itemList->route()->getName());
        $request = TrackingNumber::filter($itemList->all())->withAll();

        if ($isOwnOnly) {
            $request->where(['buyer_id' => $user->id]);
        }

        $fileName = ExportTrait::removeRestrictedChars(Carbon::now()->format('m-d-Y') . ' TrackingNumber list ');

        $resource->url = TrackingNumberExportResource::exportCSV(
            $request->byCreated((bool)$itemList->get('showAll'))
                ->leftJoin('users', 'tracking_numbers.buyer_id', 'users.id')
                ->bySearch($itemList->get('search'))
                ->byOrder(
                    'tracking_numbers.created_at',
                    $itemList->getSortOrder(),
                    $itemList->getSortField()
                )->get(),
            $fileName
        );

        return new CsvResource($resource);
    }
}
