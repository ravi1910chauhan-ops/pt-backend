<?php

namespace App\Services\Sellercloud;

use App;
use App\Models\Item\Item;
use App\Models\Synchronize\SynchronizeLog;
use App\Models\Synchronize\SynchronizeTask;
use App\Services\Image\ImageService;
use App\Services\Sellercloud\exceptions\SellercloudException;
use Illuminate\Support\Arr;

/**
 * @SuppressWarnings(PHPMD)
 */
class ItemSyncService extends SyncService
{
    public function sync(): bool
    {
        SynchronizeTask::checkRunning(SynchronizeTask::TASK_SYNCHRONIZE_ITEM);
        $this->task = SynchronizeTask::create([
            'task_type' => SynchronizeTask::TASK_SYNCHRONIZE_ITEM,
            'status' => SynchronizeTask::STATUS_IN_PROCESS
        ]);

        $items = Item::where('sync_status', SyncStatus::SYNC_REQUIRED)
            ->where('sync', '=', true)
            // cron runs sync every 15 minutes so makes sence to limit (it can be removed later)
            ->limit(100)
            ->orderBy('updated_at', 'desc')->get();

        foreach ($items as $item) {
            $this->entityLog = $this->task->prepareEntityLog($item->id, SynchronizeLog::ENTITY_TYPE_ITEM);
            try {
                $this->syncProduct($item);

                ($this->entityLog->hasWarning()) ? $this->task->warningTotal++ : $this->task->successTotal++;
                $this->entityLog->saveLog();
                // updateQuietly because of observers: can be removed after observers refactoring
                $item->updateQuietly(['sync_status' => SyncStatus::getStatusByLog($this->entityLog)]);
            } catch (\Throwable $e) {
                $this->task->failedTotal++;

                $this->entityLog->addError($e->getMessage());
                // Assumption: we can skip stack_trace logging if error is an instance of SellercloudExceptions
                $this->entityLog->stack_trace = substr($e->getTraceAsString(), 0, 400) . '...';
                $this->entityLog->saveLog();

                // updateQuietly because of observers: can be removed after observers refactoring
                $item->updateQuietly(['sync_status' => SyncStatus::ERROR]);
                continue;
            }
        }

        // mark task as done and store counters
        $this->task->endLog();
        return true;
    }

    // TODO: seems tha we need to add  filtering of characters is needed due to validation on sellercloud
    public function getSku(Item $model)
    {
        return trim($model->sku);
    }

    public function syncProduct(Item $model): bool
    {
        $productId = !empty($model->sync_id) ? $model->sync_id : $this->getSku($model);

        // search a product with such sku (in Sellercloud Api this param has a description search by productId)
        // on seller cloud maybe it already exists
        $response = $this->client->getProductsRequest(['SKU' => $productId]);
        $this->entityLog->logApiData($response);
        $productsResponse = $response->json();

        if (!$response->successful()) {
            throw new SellercloudException("Unable to get item info. SC response: {$response->body()}");
        }

        // if there is no such productId found on sellercloud
        if (empty($productsResponse['Items'])) {
            // creating a product on sellercloud
            $this->createProduct($model);
        }
        // we need an update request even after create request because not all of the
        // fields are able to set via create request like (MasterSKU, ASIN, SitePrice, LongDescription etc.)
        $this->updateProduct($model);

        $this->updateProductAdvancedInfo($model);

        // Sync images only if there were changes
        if ($model->sync_images_status != SyncStatus::SUCCEED) {
            $this->updateProductImages($model);
        }

        return true;
    }

    public function createProduct(Item $model)
    {
        $sku = $this->getSku($model);

        $body = [
            'CompanyId' => $this->client->companyId,
            'ProductName' => $model->title,
            'ProductSKU' => $sku,
            'ProductTypeName' => 'Default',
            'UPC' => empty($model->upc) ? '' : $model->upc,
        ];
        if (!empty($model->price)) {
            $body['DefaultPrice'] = $model->price;
            $body['SiteCost'] = (double)$model->cost + (double)$model->commission;
        }

        $response = $this->client->createProductRequest($body);
        $this->entityLog->logApiData($response);
        if (!$response->successful()) {
            // just a trick in case a product sku was changed on sellercloud after it was created on PM and a product
            // with such SKU already exists on selletcloud
            if (!$response->body() == "Another product with same SKU already exists!") {
                throw new SellercloudException("Unable to create item. SC response: {$response->body()}");
            }
        }

        $model->sync_id = $sku;
        // updateQuietly because of observers: can be removed after observers refactoring
        $model->saveQuietly();
    }

    /**
     * Updates product data on sellercloud
     */
    public function updateProduct(Item $model)
    {
        $productId = !empty($model->sync_id) ? $model->sync_id : $this->getSku($model);

        $body = [
            'ProductID' => $productId, // Indicates which product should be updated
            'CompanyId' => $this->client->companyId,
            'ProductName' => $model->title,
            'ProductTypeName' => 'Default',
            'UPC' => empty($model->upc) ? '' : $model->upc,
            'LongDescription' => empty($model->description) ? '' : $model->description,
            'MasterSKU' => $this->getSku($model),
            'ASIN' => empty($model->asin) ? '' : $model->asin,
        ];
        if (!empty($model->price)) {
            $body['DefaultPrice'] = $model->price;
            $body['SiteCost'] = (double)$model->cost + (double)$model->commission;
            $body['SitePrice'] = $model->price; // not in create
        }

        $response = $this->client->updateProductRequest($body);
        $this->entityLog->logApiData($response);

        if (!$response->successful()) {
            throw new SellercloudException("Unable to update item. SC response: {$response->body()}");
        }

        if (empty($model->sync_id)) {
            $model->sync_id = $productId;
            // updateQuietly because of observers: can be removed after observers refactoring
            $model->saveQuietly();
        }
    }

    /**
     * Updates advances product settings on sellercloud
     */
    public function updateProductAdvancedInfo(Item $model)
    {
        $fields = [
            [
                "Name" => "RequireSerialNumberScanWhileShipping",
                "Value" => (bool)$model->sellercloud_serial_required
            ],
            [
                "Name" => "QtyPerPallet",
                "Value" => !empty($model->box_quantity) ? $model->box_quantity : 0
            ],
        ];

        if ($model->sellercloud_serial_required && !empty($model->required_serial_length)) {
            $fields[] = [
                "Name" => "SerialNumberLengthScanWhileShipping",
                "Value" => $model->required_serial_length
            ];
            $fields[] = [
                "Name" => "SerialNumberLengthScanWhileShippingUseDefault",
                "Value" => false
            ];
        }

        $response = $this->client->updateProductAdvancedInfoRequest([
            "ProductID" => $model->sync_id,
            "Fields" => $fields
        ]);
        $this->entityLog->logApiData($response);

        if (!$response->successful()) {
            $this->entityLog->addWarning("Unable to update item additional info. SC response {$response->body()}");
            return false;
        }

        $responseData = $response->json();
        // Additional checks needed because each field can have its own error message
        if (isset($responseData['UpdatedSucessfully']) && $responseData['UpdatedSucessfully'] == false) {
            foreach ($responseData['Fields'] as $field) {
                if (!empty($field['ErrorMessage'])) {
                    $this->entityLog->addWarning(
                        "Field {$field['Name']} update error. SC error message: {$field['ErrorMessage']}"
                    );
                }
            }
        }
    }

    /**
     * Updates(removes and creates new) product images on sellercloud
     */
    public function updateProductImages(Item $model): void
    {
        // get images that are stored on sellercloud for this product
        $response = $this->client->getProductImagesRequest(['ProductID' => $model->sync_id]);
        $this->entityLog->logApiData($response);

        if (!$response->successful()) {
            $this->entityLog->addWarning(
                "Unable to get info about item current images. SC response: {$response->body()}"
            );
            return;
        }

        // Delete images that are stored on sellercloud for this product if any
        $data = $response->json();
        foreach ($data as $image) {
            $imageID = Arr::get($image, 'ImageID');
            if ($imageID) {
                $this->client->deleteProductImageRequest($imageID);
                $this->entityLog->logApiData($response);

                if (!$response->successful()) {
                    $this->entityLog->addWarning("Unable to delete item image. SC response: {$response->body()}");
                    return;
                }
            }
        }

        // Create images on sellercloud
        $imageRelation = $model->imageRelation;
        if ($imageRelation) {
            $url = ImageService::getLink($imageRelation->image->url);
            // TODO: Refactor this code and use laravel built in tools to
            // work with files and storage to be able to mock it
            if (App::runningUnitTests()) { // temporary override because unable to mock
                $url = $imageRelation->image->url;
            }
            $info = pathinfo($url);

            $image = file_get_contents($url);
            $extension = isset($info['extension']) ? $info['extension'] : '';
            if ($image) {
                $content = [
                    'ProductID' => $model->sync_id,
                    'Content' => base64_encode($image),
                    'FileName' => 'image-' . $model->id . '.' . $extension,
                    'Caption' => 'image-' . $model->id,
                    'Properties' => [
                        'IsDefault' => true,
                    ]
                ];

                $response = $this->client->createProductImageRequest($content);
                $this->entityLog->logApiData($response);

                if (!$response->successful()) {
                    $this->entityLog->addWarning("Unable to create item image. SC response: {$response->body()}");
                }
            }
        }

        $model->updateQuietly(['sync_images_status' => SyncStatus::SUCCEED]);
    }
}
