<?php

namespace App\Http\Controllers\Api\CreditCharge;

use App\Exceptions\GeneralException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\CreditCharge\CreditChargeDelete;
use App\Http\Requests\Api\CreditCharge\CreditChargeList;
use App\Http\Requests\Api\CreditCharge\CreditChargeRequest;
use App\Http\Resources\Api\CreditCharge\CreditChargeResource;
use App\Http\Resources\Api\CreditCharge\CreditChargeTotalResource;
use App\Http\Resources\Api\Csv\CreditCharge\CreditChargeExportResource;
use App\Http\Resources\Api\Csv\CsvResource;
use App\Http\Resources\Traits\ExportTrait;
use App\Models\Auth\User;
use App\Models\CreditCharge\CreditCharge;
use App\Models\Csv\Csv;
use App\Services\CreditCharge\CreditChargeService;
use App\Services\Permissions\RoleService;
use Carbon\Carbon;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CreditChargeController extends Controller
{
    /**
     * @param CreditCharge $item
     * @return CreditChargeResource
     */
    public function view(CreditCharge $item): CreditChargeResource
    {
        return new CreditChargeResource($item);
    }

    /**
     * @param CreditChargeRequest $request
     * @param CreditChargeService $service
     * @return CreditChargeResource
     * @throws GeneralException
     */
    public function create(CreditChargeRequest $request, CreditChargeService $service): CreditChargeResource
    {
        return new CreditChargeResource($service->create($request->all(), Auth::user()));
    }

    /**
     * @param CreditCharge $item
     * @param CreditChargeRequest $request
     * @param CreditChargeService $service
     * @return CreditChargeResource
     * @throws GeneralException
     */
    public function update(
        CreditCharge $item,
        CreditChargeRequest $request,
        CreditChargeService $service
    ): CreditChargeResource {
        return new CreditChargeResource($service->update($item, $request->all()));
    }

    /**
     * @param CreditChargeDelete $chargeDelete
     * @return Response
     */
    public function delete(CreditChargeDelete $chargeDelete, CreditChargeService $service): Response
    {
        $item = CreditCharge::where('id', $chargeDelete->get('id'))->firstOrFail();

        $service->delete($item);

        return response("", 204);
    }

    /**
     * @return CreditChargeTotalResource
     */
    public function total(CreditChargeList $request): CreditChargeTotalResource
    {
        return new CreditChargeTotalResource(
            CreditCharge::filter($request->all())
            ->bySearch($request->get('search'))
            ->select(DB::raw('credit_charges.id,credit_charges.buyer_id,credit_charges.type,
            credit_charges.created_by,credit_charges.notes,credit_charges.created_at,
            credit_charges.updated_at, CASE WHEN type = 2 THEN amount * -1 ELSE amount END as amount,
            users.uid as uid'))
            ->leftJoin('users', 'credit_charges.buyer_id', 'users.id')
        );
    }

    /**
     * @param CreditChargeList $creditChargeListRequest
     * @param RoleService $roleService
     * @return AnonymousResourceCollection
     */
    public function list(
        CreditChargeList $creditChargeListRequest,
        RoleService $roleService
    ): AnonymousResourceCollection {
        /** @var User $user */
        $user = Auth::user();
        $isOwnOnly = $roleService->isOwnPermission($user, $creditChargeListRequest->route()->getName());
        $request = CreditCharge::filter($creditChargeListRequest->all())->withAll();

        if ($isOwnOnly) {
            $request->where(['buyer_id' => $user->id]);
        }

        $creditChargeList = $request->bySearch($creditChargeListRequest->get('search'))
            ->select(DB::raw('credit_charges.id,credit_charges.buyer_id,credit_charges.type,
            credit_charges.created_by,credit_charges.notes,credit_charges.created_at,
            credit_charges.updated_at, CASE WHEN type = 2 THEN amount * -1 ELSE amount END as amount,
            users.uid as uid'))
            ->leftJoin('users', 'credit_charges.buyer_id', 'users.id')
            ->byOrder(
                'credit_charges.id',
                $creditChargeListRequest->getSortOrder(),
                $creditChargeListRequest->getSortField()
            );
        if ($creditChargeListRequest->getPerPage() < 0) {
            return CreditChargeResource::collection($creditChargeList->get());
        }
        return CreditChargeResource::collection(
            $creditChargeList->paginate($creditChargeListRequest->getPerPage())
        );
    }

    /**
     * @param CreditChargeList $creditChargeListRequest
     * @param RoleService $roleService
     * @return CsvResource
     */
    public function export(CreditChargeList $creditChargeListRequest, RoleService $roleService): CsvResource
    {
        $resource = new Csv();
        /** @var User $user */
        $user = Auth::user();
        $isOwnOnly = $roleService->isOwnPermission($user, $creditChargeListRequest->route()->getName());
        $request = CreditCharge::filter($creditChargeListRequest->all())->withAll();

        if ($isOwnOnly) {
            $request->where(['buyer_id' => $user->id]);
        }

        $creditChargeList = $request->bySearch($creditChargeListRequest->get('search'))
            ->select(DB::raw('credit_charges.id,credit_charges.buyer_id,credit_charges.type,
            credit_charges.created_by,credit_charges.notes,credit_charges.created_at,
            credit_charges.updated_at, CASE WHEN type = 2 THEN amount * -1 ELSE amount END as amount,
            users.uid as uid'))
            ->leftJoin('users', 'credit_charges.buyer_id', 'users.id')
            ->byOrder(
                'credit_charges.id',
                $creditChargeListRequest->getSortOrder(),
                $creditChargeListRequest->getSortField()
            );

        $search = $creditChargeListRequest->get('search');
        if (!empty($search)) {
            $search = ' ' . $search;
        }
        $fileName = ExportTrait::removeRestrictedChars(Carbon::now()->format('m-d-Y') . ' Credit charge list') .
            $search;

        $resource->url = CreditChargeExportResource::exportCSV(
            $creditChargeList->get(),
            $fileName
        );

        return new CsvResource($resource);
    }
}
