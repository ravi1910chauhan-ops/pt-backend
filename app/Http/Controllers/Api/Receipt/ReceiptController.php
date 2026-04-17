<?php

namespace App\Http\Controllers\Api\Receipt;

use App\Exceptions\GeneralException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Receipt\ReceiptCreate;
use App\Http\Requests\Api\Receipt\ReceiptUpdate;
use App\Http\Requests\Api\Receipt\SearchReceiptTracking;
use App\Http\Resources\Api\Receipt\ReceiptResource;
use App\Models\Receipt\Receipt;
use App\Models\TrackingNumber\TrackingNumber;
use App\Services\Receipt\CreateReceiptService;
use App\Services\Receipt\ReceiptService;
use App\Services\Receipt\UpdateReceiptService;
use Illuminate\Support\Facades\Auth;

class ReceiptController extends Controller
{
    private ReceiptService $receiptService;

    /**
     * ReceiptController constructor.
     */
    public function __construct(ReceiptService $receiptService)
    {
        $this->receiptService = $receiptService;
    }

    /**
     * @param ReceiptCreate $receiptCreate
     * @return ReceiptResource
     * @throws GeneralException
     */
    public function create(ReceiptCreate $receiptCreate, CreateReceiptService $service): ReceiptResource
    {
        if ($receiptCreate->get('step') < 5) {
            abort(204);
        }

        return new ReceiptResource($service->create($receiptCreate->all(), Auth::user()));
    }

    /**
     * @param Receipt $item
     * @param ReceiptUpdate $receiptUpdate
     * @return ReceiptResource
     * @throws GeneralException
     */
    public function update(Receipt $item, ReceiptUpdate $receiptUpdate, UpdateReceiptService $service): ReceiptResource
    {
        if ($receiptUpdate->get('step') < 5) {
            abort(204);
        }

        $receipt = $service->update($item, $receiptUpdate->all(), Auth::user());
        return new ReceiptResource($receipt);
    }

    /**
     * @param SearchReceiptTracking $searchReceiptTracking
     * @return ReceiptResource
     */
    public function search(SearchReceiptTracking $searchReceiptTracking): ReceiptResource
    {
        /** @var TrackingNumber $trackingNumber */
        $trackingNumber = TrackingNumber::query()->where(
            'tracking_number',
            $searchReceiptTracking->get('trackingNumber')
        )->first();
        return new ReceiptResource($this->receiptService->searchByTrackingNumber($trackingNumber));
    }
}
