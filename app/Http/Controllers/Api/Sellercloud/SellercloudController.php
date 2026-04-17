<?php

namespace App\Http\Controllers\Api\Sellercloud;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Sellercloud\Sync;
use App\Http\Requests\Api\Sellercloud\SynchronizeLogList;
use App\Http\Resources\Api\Csv\CsvResource;
use App\Http\Resources\Api\Csv\Sellercloud\SynchronizeLogExportResource;
use App\Http\Resources\Api\Sellercloud\SynchronizeLogResource;
use App\Http\Resources\Traits\ExportTrait;
use App\Models\Csv\Csv;
use App\Models\Synchronize\SynchronizeLog;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Artisan;
use Illuminated\Console\MutexRuntimeException;
use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;

class SellercloudController extends Controller
{
    /**
     * @param SynchronizeLogList $synchronizeLogListRequest
     * @return AnonymousResourceCollection
     */
    public function list(
        SynchronizeLogList $synchronizeLogListRequest
    ): AnonymousResourceCollection {
        $request = SynchronizeLog::filter($synchronizeLogListRequest->all());

        $synchronizeLogList = $request->byOrder(
            'synchronize_logs.id',
            $synchronizeLogListRequest->getSortOrder(),
            $synchronizeLogListRequest->getSortField()
        );
        if ($synchronizeLogListRequest->getPerPage() < 0) {
            return SynchronizeLogResource::collection($synchronizeLogList->get());
        }
        return SynchronizeLogResource::collection(
            $synchronizeLogList->paginate($synchronizeLogListRequest->getPerPage())
        );
    }

    /**
     * @param SynchronizeLogList $listRequest
     * @return CsvResource
     */
    public function export(SynchronizeLogList $listRequest): CsvResource
    {
        $resource = new Csv();
        $fileName = ExportTrait::removeRestrictedChars(Carbon::now()->format('m-d-Y') . ' SellercloudLog');
        $resource->url = SynchronizeLogExportResource::exportCSV(
            SynchronizeLog::filter($listRequest->all())
                ->byOrder('synchronize_logs.id', null, null)->get(),
            $fileName
        );
        return new CsvResource($resource);
    }

    /**
     * Run sellercloud sync command manually
     */
    public function sync(Sync $syncRequest)
    {
        ini_set('memory_limit', '-1');
        // because items are synced every 15 minutes (can be removed later)
        ini_set('max_execution_time', '900'); // in seconds 15*60

        $mapper = [
            SynchronizeLog::ENTITY_TYPE_ITEM => 'items',
            SynchronizeLog::ENTITY_TYPE_RECEIPT => 'receipts',
            SynchronizeLog::ENTITY_TYPE_INVOICE => 'invoices',
            SynchronizeLog::ENTITY_TYPE_WAREHOUSE => 'warehouses',
        ];

        $type = $mapper[$syncRequest->entityType];

        try {
            Artisan::call("sync:{$type}");
        } catch (MutexRuntimeException $e) {
            throw new UnprocessableEntityHttpException(
                "Synchronisation of this entity is already running. Please try again later."
            );
        }

        return response(['message' => Artisan::output()], 201);
    }
}
