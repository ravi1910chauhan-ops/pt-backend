<?php

/**
 * Copyright © 2020 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Services\Receipt;

use App\Exceptions\GeneralException;
use App\Models\Item\Item;
use App\Services\Item\CheckUpcService;
use App\Services\Item\CreateItemService;
use App\Services\Sellercloud\SyncStatus;
use Exception;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

/**
 * Class ReceiptItemService
 * @package App\Services\Receipt
 */
class ReceiptItemService extends CreateItemService
{
    /**
     * @param array $data
     * @return Item|Model|null
     * @throws GeneralException|GuzzleException
     */
    public function create(array $data): Item|Model|null
    {
        DB::beginTransaction();
        try {
            $upcLookup = $this->checkUpcService->lookup(Arr::get($data, 'upc'));
        } catch (Exception $e) {
            return null;
        }

        $item = $this->createItemModel($this->prepareItemData($data, $upcLookup));

        if (!$item) {
            DB::rollBack();
            return null;
        }

        $this->createImage($upcLookup, $item);

        DB::commit();
        return $item;
    }

    /**
     * @param array $requestData
     * @param mixed $upcLookup
     * @return array
     */
    private function prepareItemData(array $requestData, mixed $upcLookup): array
    {
        $itemData = [];
        if ($upcLookup) {
            $itemData = [
                'exists_on_upc_db' => true,
                'upc_url' => CheckUpcService::getUpcUrl((string)Arr::get($requestData, 'upc')),
                'upc' => Arr::get($requestData, 'upc'),
                'title' => Arr::get($upcLookup, 'title'),
                'model' => Arr::get($upcLookup, 'model'),
                'brand' => Arr::get($upcLookup, 'brand'),
                'color' => Arr::get($upcLookup, 'color'),
                'dimensions' => Arr::get($upcLookup, 'dimensions'),
                'weight' => Arr::get($upcLookup, 'weight'),
                'description' => Arr::get($upcLookup, 'description'),
                'status' => Item::STATUS_DISABLED,
                'created_in_receipt' => true,
                'sync' => (bool)Arr::get($requestData, 'sync'),
                'sync_status' => SyncStatus::SYNC_REQUIRED,
                'sync_images_status' => SyncStatus::SYNC_REQUIRED,
            ];
            $sku = $this->generateSku(
                (string)$itemData['model'],
                (string)$itemData['brand'],
                (string)Arr::get($upcLookup, 'title'),
                (string)Arr::get($requestData, 'upc'),
            );
            $itemData['sku'] = $sku;
        }

        return $itemData;
    }
}
