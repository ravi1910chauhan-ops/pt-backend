<?php

namespace App\Services\Sellercloud;

use App\Models\Synchronize\SynchronizeLog;
use App\Models\Synchronize\SynchronizeTask;
use App\Models\Warehouse\Warehouse;
use App\Services\Sellercloud\exceptions\SellercloudException;
use Illuminate\Support\Arr;

class WarehouseSyncService extends SyncService
{
    private const  DEFAULT_PAGE = 1;
    private const  DEFAULT_PAGE_SIZE = 50;

    /**
     * @return bool
     */
    public function sync(): bool
    {
        SynchronizeTask::checkRunning(SynchronizeTask::TASK_SYNCHRONIZE_WAREHOUSE);
        $this->task = SynchronizeTask::create([
            'task_type' => SynchronizeTask::TASK_SYNCHRONIZE_WAREHOUSE,
            'status' => SynchronizeTask::STATUS_IN_PROCESS
        ]);

        $content = [
            'pageNumber' => self::DEFAULT_PAGE,
            'pageSize' => self::DEFAULT_PAGE_SIZE,
        ];

        $response = $this->client->getWarehousesRequest($content);

        if (!$response->successful()) {
            throw new SellercloudException(
                "Unable to get warehouse list. SC response {$response->body()}"
            );
        }

        $data = $response->json();
        $sellercloudWarehouses = Arr::get($data, 'Items', []);

        $warehouses = Warehouse::get();
        foreach ($warehouses as $warehouse) {
            foreach ($sellercloudWarehouses as $sellercloudWarehouse) {
                $sellercloudWarehouseName = $this->getFilteredName($sellercloudWarehouse);

                // if warehouse_id in PM is the same as sellercloud warehouse name
                if (strtoupper($warehouse->warehouse_id) == strtoupper($sellercloudWarehouseName)) {
                    // only updating warehouse if sync_id stored in the PM record is different
                    if ($warehouse->sync_id != $sellercloudWarehouse['ID']) {
                        $this->syncWarehouse($warehouse, $sellercloudWarehouse);
                    } else {
                        $this->task->skippedTotal++;
                    }
                }
            }
        }

        $this->task->endLog();

        return false;
    }

    /**
     * Save id from sellercloud to sync_id of the warehouse record on pointsmaker
     */
    private function syncWarehouse(Warehouse $warehouse, $sellercloudWarehouse)
    {
        $this->entityLog = $this->task
            ->prepareEntityLog($warehouse->id, SynchronizeLog::ENTITY_TYPE_WAREHOUSE);

        try {
            $warehouse->sync_id = $sellercloudWarehouse['ID']; // we are saving id from sellercloud

            // saveQuietly because of observers: can be removed after observers refactoring
            $warehouse->saveQuietly();

            $this->task->successTotal++;
            $this->entityLog->saveLog();
        } catch (\Throwable $e) {
            $this->task->failedTotal++;

            $this->entityLog->addError($e->getMessage());
            $this->entityLog->stack_trace = $e->getTraceAsString();
            $this->entityLog->saveLog();
        }
    }

    /**
     * @param array $data
     * @return string
     */
    private function getFilteredName(array $data): string
    {
        $name = Arr::get($data, 'Name');
        $pos = strpos($name, '#');
        if ($pos !== false) {
            $name = substr($name, $pos);
        }
        return trim($name, '#');
    }
}
