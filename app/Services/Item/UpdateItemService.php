<?php

/**
 * Copyright © 2020 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Services\Item;

use App\Models\Image\ImageRelation;
use App\Models\Item\Item;
use App\Services\Image\ImageRelationService;
use App\Services\Sellercloud\SyncStatus;
use Exception;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

/**
 * Class UpdateItemService
 * @package App\Services\Item
 */
class UpdateItemService
{

    private ImageRelationService $imageRelationService;
    private CheckUpcService $checkUpcService;

    public function __construct(ImageRelationService $imageRelationService, CheckUpcService $checkUpcService)
    {
        $this->imageRelationService = $imageRelationService;
        $this->checkUpcService = $checkUpcService;
    }

    /**
     * @param array $data
     * @return array
     */
    private function getData(array $data): array
    {
        $sellercloudSerialRequired = $data['sellercloudSerialRequired'] ?? false;
        $serialRequired = $data['serialRequired'] ?? false;

        if ($sellercloudSerialRequired) {
            $serialRequired = true;
        }

        return [
            'sku' => $data['sku'],
            'title' => $data['title'],
            'cost' => Arr::get($data, 'cost'),
            'double_verify' => $data['doubleVerify'] ?? false,
            'serial_required' => $serialRequired,
            'sellercloud_serial_required' => $sellercloudSerialRequired,
            'upc' => Arr::get($data, 'upc'),
            'exists_on_upc_db' => false,
            'model' => Arr::get($data, 'model'),
            'part_number' => Arr::get($data, 'partNumber'),
            'brand' => Arr::get($data, 'brand'),
            'asin' => Arr::get($data, 'asin'),
            'required_serial_length' => Arr::get($data, 'requiredSerialLength'),
            'description' => Arr::get($data, 'description'),
            'color' => Arr::get($data, 'color'),
            'dimension' => Arr::get($data, 'dimension'),
            'weight' => Arr::get($data, 'weight'),
            'price' => Arr::get($data, 'price'),
            'commission' => $data['commission'] ?? 0.00,
            'box_quantity' => Arr::get($data, 'boxQuantity'),
            'box_weight' => Arr::get($data, 'boxWeight'),
            'box_type_id' => Arr::get($data, 'boxTypeId'),
            'sync' => Arr::get($data, 'sync'),
            'sync_status' => SyncStatus::SYNC_REQUIRED,
            'receive_by_date' => Arr::get($data, 'receiveByDate'),
        ];
    }

    /**
     * @param array $data
     * @return array
     */
    private function filterData(array $data): array
    {
        $fields = [
            'required_serial_length',
            'box_quantity',
            'box_weight',
            'weight',
            'price',
            'commission',
        ];
        foreach ($fields as $field) {
            if (isset($data[$field]) && $data[$field] === 0) {
                unset($data[$field]);
            }
        }
        return $data;
    }

    /**
     * @param Item $item
     * @param array $data
     * @return Item
     */
    public function update(Item $item, array $data): Item
    {
        $content = $this->filterData($this->getData($data));
        $upcLookup = null;
        if (strcmp((string)$content['upc'], (string)$item->upc ?? '') !== 0) {
            try {
                $upcLookup = $this->checkUpcService->lookup($content['upc']);
            } catch (Exception $e) {
                $upcLookup = null;
            }

            $content['upc_url'] = null;

            if ($upcLookup) {
                $content['exists_on_upc_db'] = true;
            }

            if ($upcLookup && !empty((string)Arr::get($data, 'upc'))) {
                $content['upc_url'] = CheckUpcService::getUpcUrl((string)Arr::get($data, 'upc'));
            }
        }

        try {
            DB::beginTransaction();

            $item->update($content);
            $this->imageRelationService->create(ImageRelation::MODEL_ITEM, $item->id, Arr::get($data, 'imageId'));
            (new RecalculateItemService())->updateCalculatedFields($item);

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }

        return $item;
    }
}
