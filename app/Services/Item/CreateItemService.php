<?php

/**
 * Copyright © 2020 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Services\Item;

use App\Exceptions\GeneralException;
use App\Helpers\ConstantHelper;
use App\Models\Image\ImageRelation;
use App\Models\Item\Item;
use App\Models\Warehouse\Warehouse;
use App\Services\Image\CreateImageService;
use App\Services\Image\ImageRelationService;
use App\Services\Sellercloud\SyncStatus;
use Exception;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

/**
 * Class CreateItemService
 * @package App\Services\Item
 */
class CreateItemService
{
    protected CheckUpcService $checkUpcService;
    protected ImageRelationService $imageRelationService;
    protected CreateImageService $createImageService;

    /**
     * @param CheckUpcService $checkUpcService
     * @param ImageRelationService $imageRelationService
     * @param CreateImageService $createImageService
     */
    public function __construct(
        CheckUpcService      $checkUpcService,
        ImageRelationService $imageRelationService,
        CreateImageService   $createImageService
    ) {
        $this->checkUpcService = $checkUpcService;
        $this->imageRelationService = $imageRelationService;
        $this->createImageService = $createImageService;
    }


    /**
     * @param array $data
     * @return Item|Model|null
     * @throws GeneralException|GuzzleException
     */
    public function create(array $data): Item|Model|null
    {
        try {
            $upcLookup = Arr::get($data, 'upc') ? $this->checkUpcService->lookup(Arr::get($data, 'upc')) : null;
        } catch (Exception $e) {
            $upcLookup = null;
        }

        try {
            DB::beginTransaction();
            $item = $this->createItemModel($this->prepareItemData($data, $upcLookup));

            if (!$item) {
                throw new GeneralException('Item was not created');
            }

            $this->createImage($upcLookup, $item);

            (new RecalculateItemService())->updateCalculatedFields($item);

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }

        return $item;
    }

    /**
     * @param Item $item
     * @return array
     */
    public function getWarehouseInventory(Item $item): array
    {
        $warehouses = Warehouse::query()->get();
        $result = [];
        foreach ($warehouses as $warehouse) {
            $inventory = $warehouse->getTotalByItem($item->id);
            if ($inventory != 0) {
                $result[] = [
                    'warehouseId' => $warehouse->warehouse_id,
                    'quantity' => $inventory,
                    'cost' => round((double)($inventory * (double)$item->calculated_cost), 2)
                ];
            }
        }

        return $result;
    }

    /**
     * @param string $model
     * @param string $brand
     * @param string $title
     * @param string|null $upc
     * @return string
     */
    public function generateSku(string $model, string $brand, string $title, ?string $upc = null): string
    {
        if (strlen($model) && strlen($brand)) {
            $sku = strtoupper($brand) . '-' . strtoupper($model);
            $uniqueSku = $this->getUniqueSku($sku, $upc);
            return substr($uniqueSku, 0, 40);
        }

        if ((strlen($model) && strlen($title)) || (strlen($brand) && strlen($title))) {
            $sku = strtoupper($brand) . '-' . substr(strtoupper($title), 0, 20);
            $uniqueSku = $this->getUniqueSku($sku, $upc);
            return substr($uniqueSku, 0, 40);
        }

        if (strlen($model) == 0 && strlen($brand) == 0 && strlen($title)) {
            $sku = strtoupper($title);
            $uniqueSku = $this->getUniqueSku($sku, $upc);
            return substr($uniqueSku, 0, 40);
        }

        return '';
    }

    protected function getUniqueSku(string $sku, ?string $upc = ''): string
    {
        $i = 1;
        $uniqueSku = preg_replace(ConstantHelper::SKU_PREG_REPLACE_PATTERN, '', $sku);
        while (!empty(Item::query()->where('sku', $uniqueSku)->first())) {
            $uniqueSku = $sku . '-' . substr($upc, strlen($upc) - $i);
            $i++;
        }

        return $uniqueSku;
    }

    /**
     * @param mixed $upcLookup
     * @param Item $item
     * @return void
     * @throws GeneralException
     */
    protected function createImage(mixed $upcLookup, Item $item): void
    {
        if ($upcLookup && $upcLookup['imageUrl']) {
            $uploadedFile = $this->createImageService->downloadImage($upcLookup['imageUrl']);
            if ($uploadedFile) {
                $fullImage = $this->createImageService->create(['imageFile' => $uploadedFile]);
                $this->imageRelationService->create(ImageRelation::MODEL_ITEM, $item->id, $fullImage->id);
            }
        }
    }

    /**
     * @param array $data
     * @return Item|Model|null
     */
    protected function createItemModel(array $data): Item|Model|null
    {
        return Item::create($data);
    }

    /**
     * @param array $requestData
     * @param mixed $upcLookup
     * @return array
     */
    private function prepareItemData(array $requestData, mixed $upcLookup): array
    {
        if ($upcLookup) {
            $itemData = [
                'exists_on_upc_db' => true,
                'upc_url' => CheckUpcService::getUpcUrl((string)Arr::get($requestData, 'upc')),
                'model' => Arr::get($upcLookup, 'model'),
                'brand' => Arr::get($upcLookup, 'brand'),
                'color' => Arr::get($upcLookup, 'color'),
                'dimensions' => Arr::get($upcLookup, 'dimensions'),
                'weight' => Arr::get($upcLookup, 'weight'),
                'description' => Arr::get($upcLookup, 'description'),
                'asin' => Arr::get($upcLookup, 'asin'),
            ];
        }
        $itemData['title'] = Arr::get($requestData, 'title');
        $itemData['sku'] = Arr::get($requestData, 'sku');
        $itemData['cost'] = Arr::get($requestData, 'cost');
        $itemData['upc'] = Arr::get($requestData, 'upc');
        $itemData['status'] = Arr::get($requestData, 'isReceipt') ? Item::STATUS_DISABLED : Item::STATUS_ENABLED;
        $itemData['sync'] = true;
        $itemData['sync_status'] = SyncStatus::SYNC_REQUIRED;
        $itemData['sync_images_status'] = SyncStatus::SYNC_REQUIRED;

        return $itemData;
    }
}
