<?php

namespace App\Http\Controllers\Api\Serial;

use App\Exceptions\GeneralException;
use App\Exceptions\MessagesList;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Serial\SerialCreate;
use App\Http\Requests\Api\Serial\SerialDelete;
use App\Http\Requests\Api\Serial\SerialList;
use App\Http\Requests\Api\Serial\SerialUpdate;
use App\Http\Resources\Api\Csv\CsvResource;
use App\Http\Resources\Api\Csv\Serial\SerialExportResource;
use App\Http\Resources\Api\Serial\SerialResource;
use App\Http\Resources\Traits\ExportTrait;
use App\Models\Auth\User;
use App\Models\Csv\Csv;
use App\Models\Serial\Serial;
use App\Models\Serial\SerialHistory;
use App\Services\Permissions\RoleService;
use App\Services\Serial\CreateSerialService;
use App\Services\Serial\DeleteSerialService;
use App\Services\Serial\UpdateSerialService;
use App\Validators\ErrorList;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class SerialController extends Controller
{
    /**
     * @param SerialList $serialList
     * @return AnonymousResourceCollection
     */
    public function list(SerialList $serialList): AnonymousResourceCollection
    {
        $perPage = $serialList->get('perPage', Config::get('app.defaultPerPage'));
        return SerialResource::collection(
            SerialHistory::filter($serialList->all())->withAll()
                ->select(DB::raw('serial_histories.id as id, serial_histories.serial_id, s.item_id,
                serial_histories.receipt_id as receipt_id,
                serial_histories.invoice_id as invoice_id, s.created_by as created_by,
                serial_histories.created_at as created_at, serial_histories.updated_at as updated_at,
                i.sku as sku,b.uid as uid'))
                ->leftJoin('serials as s', 'serial_histories.serial_id', 's.id')
                ->leftJoin('items as i', 's.item_id', 'i.id')
                ->leftJoin('receipts as r', 'serial_histories.receipt_id', 'r.id')
                ->leftJoin('invoices as inv', 'serial_histories.invoice_id', 'inv.id')
                ->leftJoin('users as b', 'r.buyer_id', 'b.id')
                ->where('is_used', true)
                ->bySearch($serialList->get('search'))
                ->groupBy('serial_histories.id')
                ->byOrder('serial_histories.id', $serialList->getSortOrder(), $serialList->getSortField())
                ->paginate($perPage)
        );
    }

    /**
     * @param Serial $serial
     * @param SerialUpdate $serialUpdate
     * @param UpdateSerialService $updateSerialService
     * @return SerialResource
     */
    public function update(
        Serial $serial,
        SerialUpdate $serialUpdate,
        UpdateSerialService $updateSerialService
    ): SerialResource {
        /** @var Serial $serialModel */
        $updateSerialService->update($serial, $serialUpdate->all());
        return new SerialResource($serial->history()->latest()->first());
    }

    /**
     * @param SerialCreate $serialCreate
     * @param CreateSerialService $createSerialService
     * @return SerialResource|JsonResponse
     * @throws GeneralException
     */
    public function create(
        SerialCreate $serialCreate,
        CreateSerialService $createSerialService
    ): SerialResource|JsonResponse {
        if (Auth::user()->role_id == User::ROLE_RECEIVER && !$serialCreate->get('isReceipt')) {
            abort(403, MessagesList::FORBIDDEN);
        }
        $serial = null;
        if ($serialCreate->get('isReceipt')) {
            /** @var Serial $serialModel */
            $serialModel = Serial::query()
                ->where('serial', $serialCreate->get('serialCode'))
                ->where('is_used', true)
                ->first();
            $serial = $serialModel ? $serialModel->history()->latest()->first() : null;
        }
        if (!$serial) {
            $validator = $this->getValidationFactory()
                ->make(
                    $serialCreate->all(),
                    [
                        'serialCode' => Rule::unique('serials', 'serial')->where('is_used', true)
                    ]
                );
            if ($validator->fails()) {
                return response()->json(
                    [
                        [
                            'field' => 'serialCode',
                            'message' => 'Serial ' . $serialCreate->get('serialCode') . ' has already been taken.',
                            'code' => ErrorList::UNIQUE_INVALID,
                        ]
                    ],
                    422
                );
            }
            $serial = $createSerialService->create($serialCreate->all(), Auth::user());
        }

        if (!$serial) {
            return response()->json(
                [
                    [
                        'field' => 'serialCode',
                        'message' => __('exceptions.backend.access.serial.create_error'),
                        'code' => ErrorList::RECEIPT_SERIAL_ERROR,
                    ]
                ],
                422
            );
        }

        return new SerialResource($serial);
    }

    /**
     * @param SerialDelete $serialDelete
     * @param DeleteSerialService $deleteSerialService
     * @return Response
     */
    public function delete(SerialDelete $serialDelete, DeleteSerialService $deleteSerialService): Response
    {
        /** @var Serial $serial */
        $serial = Serial::query()->where('id', $serialDelete->get('id'))->first();
        $deleteSerialService->delete($serial);
        return response("", 204);
    }

    /**
     * @param SerialList $serialList
     * @param RoleService $roleService
     * @return CsvResource
     */
    public function export(SerialList $serialList, RoleService $roleService): CsvResource
    {
        $resource = new Csv();
        /** @var User $user */
        $user = Auth::user();
        $isOwnOnly = $roleService->isOwnPermission($user, $serialList->route()->getName());
        $request = SerialHistory::filter($serialList->all())->withAll();

        if ($isOwnOnly) {
            $request->where(['buyer_id' => $user->id]);
        }

        $search = $serialList->get('search');
        if (!empty($search)) {
            $search = ' ' . $search;
        }

        $serialList = $request->select(DB::raw('serial_histories.id as id, serial_histories.serial_id, s.item_id,
                serial_histories.receipt_id as receipt_id,
                serial_histories.invoice_id as invoice_id, s.created_by as created_by,
                serial_histories.created_at as created_at, serial_histories.updated_at as updated_at,
                i.sku as sku,b.uid as uid'))
                ->leftJoin('serials as s', 'serial_histories.serial_id', 's.id')
                ->leftJoin('items as i', 's.item_id', 'i.id')
                ->leftJoin('receipts as r', 'serial_histories.receipt_id', 'r.id')
                ->leftJoin('invoices as inv', 'serial_histories.invoice_id', 'inv.id')
                ->leftJoin('users as b', 'r.buyer_id', 'b.id')
                ->where('is_used', true)
                ->bySearch($serialList->get('search'))
                ->groupBy('serial_histories.id')
                ->byOrder('serial_histories.created_at', $serialList->getSortOrder(), $serialList->getSortField());

        $fileName = ExportTrait::removeRestrictedChars(Carbon::now()->format('m-d-Y') . ' Serials list') .
            $search;

        $resource->url = SerialExportResource::exportCSV(
            $serialList->get(),
            $fileName
        );

        return new CsvResource($resource);
    }
}
