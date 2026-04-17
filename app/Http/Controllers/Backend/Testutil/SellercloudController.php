<?php

namespace App\Http\Controllers\Backend\Testutil;

use App\Http\Controllers\Controller;
use App\Models\Item\Item;
use App\Models\Synchronize\SynchronizeLog;
use App\Models\Synchronize\SynchronizeTask;
use App\Services\Sellercloud\exceptions\SellercloudException;
use App\Services\Sellercloud\ItemSyncService;
use App\Services\Sellercloud\SellecloudClient;
use Carbon\Carbon;
use Illuminate\Support\Facades\Artisan;

class SellercloudController extends Controller
{
    public function updatesList()
    {
        $tasks = SynchronizeTask::where('created_at', '>', Carbon::now()->subDays(1)->timestamp)
            ->orderBy('id', 'desc')
            ->limit(50)
            ->get();

        return view('testutil.sellercloud.updates-list', ['tasks' => $tasks]);
    }

    public function updatesItems()
    {
        $taskId = request()->get('taskId', '');
        $itemsQuery = SynchronizeLog::orderBy('id', 'desc');

        if ($taskId) {
            $itemsQuery->where('synchronize_task_id', $taskId);
        } else {
            $itemsQuery->limit(10);
        }
        $items = $itemsQuery->get();

        return view('testutil.sellercloud.updates-items', ['items' => $items]);
    }

    public function sync()
    {
        $type = request()->get('type', '');
        if (!in_array($type, ['items', 'invoices', 'warehouses', 'receipts'])) {
            abort(404, 'Unknown sync type');
        }

        Artisan::call("sync:{$type}");
        return Artisan::output();
    }

    /**
     * Adds all items then are not yet exists on sellercloud
     * @return true
     */
    public function syncAllItems()
    {
        ini_set('memory_limit', '-1');
        ini_set('max_execution_time', '600');

        $syncService = new ItemSyncService();
        $syncService->task = SynchronizeTask::create([
            'task_type' => SynchronizeTask::TASK_SYNCHRONIZE_ITEM,
            'status' => SynchronizeTask::STATUS_IN_PROCESS
        ]);

        $items = Item::where('sync', '=', true)
            ->orderBy('id', 'desc')
            ->get();

        foreach ($items as $item) {
            $model = $item;
            try {
                $productId = !empty($model->sync_id) ? $model->sync_id : $syncService->getSku($model);

                // search a product with such sku (in Sellercloud Api this param has a description search by productId)
                // on seller cloud maybe it already exists
                $response = $syncService->client->getProductsRequest(['SKU' => $productId]);
                $productsResponse = $response->json();

                if (!$response->successful()) {
                    throw new SellercloudException("Unable to get item info. SC response: {$response->body()}");
                }

                // if there is no such productId found on sellercloud
                if (empty($productsResponse['Items'])) {
                    // creating a product on sellercloud
                    $syncService->createProduct($model);
                    echo $item->sku . "- Added <BR/>";
                    $syncService->task->successTotal++;
                } else {
                    echo $item->sku . "- Skipped <BR/>";
                    $syncService->task->skippedTotal++;
                }
//                // we need an update request even after create request because not all of the
//                // fields are able to set via create request like (MasterSKU, ASIN, SitePrice, LongDescription etc.)
//                $syncService->updateProduct($model);
            } catch (\Throwable $e) {
                $syncService->task->failedTotal++;
                echo $item->sku . "- Error: {$e->getMessage()}<BR/>";
                continue;
            }
        }

        // mark task as done and store counters
        $syncService->task->endLog();
        return true;
    }

    public function token()
    {
        $client = new SellecloudClient(config('sellercloud'));
        echo 'Bearer ' . $client->getToken();
    }
}
