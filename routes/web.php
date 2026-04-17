<?php

use App\Http\Controllers\Backend\DefaultController;
use App\Http\Controllers\Backend\Testutil\IndexController;
use App\Http\Controllers\Backend\Testutil\ItemController;
use App\Http\Controllers\Backend\Testutil\LogsController;
use App\Http\Controllers\Backend\Testutil\SellercloudController;
use App\Http\Controllers\Backend\Testutil\WarehousesController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|       
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [DefaultController::class, 'index']);

Route::group(
    ['middleware' => ['test-env']], // only for test env and local env
    function () {
        Route::group(
            ['prefix' => 'testutil'],
            function () {
                Route::get('/warehouses/recalculate', [WarehousesController::class, 'recalculate']);
                Route::get('/item/calculated-cost', [ItemController::class, 'calculatedCost']);
                Route::get('/sellercloud/updates-list', [SellercloudController::class, 'updatesList']);
                Route::get('/sellercloud/updates-items', [SellercloudController::class, 'updatesItems']);
                Route::get('/sellercloud/sync', [SellercloudController::class, 'sync']);
                Route::get('/sellercloud/sync-all-items', [SellercloudController::class, 'syncAllItems']);
                Route::get('/sellercloud/token', [SellercloudController::class, 'token']);
                Route::get('/logs/requests', [LogsController::class, 'requests']);
                Route::get('/logs/requests/{logItem}', [LogsController::class, 'request']);
                Route::get('/', [IndexController::class, 'index']);

//                Route::get('/archive/clear', [ArchiveController::class, 'clear']);
//                Route::get('/archive/csv/{id}', [ArchiveController::class, 'csv']);
            }
        );
    }
);
        