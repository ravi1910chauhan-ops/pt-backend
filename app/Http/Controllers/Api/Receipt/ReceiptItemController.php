<?php

namespace App\Http\Controllers\Api\Receipt;

use App\Exceptions\GeneralException;
use App\Exceptions\MessagesList;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Receipt\ReceiptItemCreate;
use App\Http\Resources\Api\Item\ItemResource;
use App\Services\Receipt\ReceiptItemService;
use GuzzleHttp\Exception\GuzzleException;

class ReceiptItemController extends Controller
{
    /**
     * @param ReceiptItemCreate $itemCreate
     * @param ReceiptItemService $receiptItemService
     * @return ItemResource
     * @throws GeneralException
     * @throws GuzzleException
     */
    public function create(
        ReceiptItemCreate $itemCreate,
        ReceiptItemService $receiptItemService,
    ): ItemResource {
        $item = $receiptItemService->create($itemCreate->all());
        if (!$item) {
            abort(404, MessagesList::UPCITEMDB_NOT_FOUND);
        }

        return new ItemResource($item);
    }
}
