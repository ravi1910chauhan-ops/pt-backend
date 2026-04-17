<?php

namespace App\Http\Controllers\Api\Receipt;

use App\Exceptions\GeneralException;
use App\Exceptions\MessagesList;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Receipt\ReceiptDealCreate;
use App\Http\Resources\Api\Deal\DealListResource;
use App\Services\Receipt\ReceiptDealResource;
use GuzzleHttp\Exception\GuzzleException;

class ReceiptDealController extends Controller
{
    /**
     * @param ReceiptDealCreate $dealCreate
     * @param ReceiptDealResource $receiptDealService
     * @return DealListResource
     * @throws GeneralException
     * @throws GuzzleException
     */
    public function create(
        ReceiptDealCreate $dealCreate,
        ReceiptDealResource $receiptDealService,
    ): DealListResource {
        $deal = $receiptDealService->create($dealCreate->all());
        if (!$deal) {
            abort(404, MessagesList::UPCITEMDB_NOT_FOUND);
        }

        return new DealListResource($deal);
    }
}
