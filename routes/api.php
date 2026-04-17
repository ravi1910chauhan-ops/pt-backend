<?php

use App\Http\Controllers\Api\Backup\BackupTaskController;
use App\Http\Controllers\Api\BoxType\BoxTypeController;
use App\Http\Controllers\Api\ConfigController;
use App\Http\Controllers\Api\CreditCharge\CreditChargeController;
use App\Http\Controllers\Api\File\FileController;
use App\Http\Controllers\Api\Geo\GeoController;
use App\Http\Controllers\Api\Image\ImageController;
use App\Http\Controllers\Api\Inventory\InventoryAdjustmentController;
use App\Http\Controllers\Api\Invoice\InvoiceController;
use App\Http\Controllers\Api\Item\ItemController;
use App\Http\Controllers\Api\Payment\PaymentController;
use App\Http\Controllers\Api\Receipt\ReceiptController;
use App\Http\Controllers\Api\Receipt\ReceiptItemController;
use App\Http\Controllers\Api\Receipt\ReceiptDealController;
use App\Http\Controllers\Api\Receiving\ReceivingController;
use App\Http\Controllers\Api\ReturnTask\ReturnTaskController;
use App\Http\Controllers\Api\RmaTracking\RmaTrackingNumberController;
use App\Http\Controllers\Api\SavedReply\SavedReplyController;
use App\Http\Controllers\Api\Search\SearchController;
use App\Http\Controllers\Api\Sellercloud\SellercloudController;
use App\Http\Controllers\Api\Serial\SerialController;
use App\Http\Controllers\Api\StaticPage\StaticPageController;
use App\Http\Controllers\Api\SwaggerController;
use App\Http\Controllers\Api\Ticket\TicketController;
use App\Http\Controllers\Api\TrackingNumber\InvoiceTrackingNumberController;
use App\Http\Controllers\Api\TrackingNumber\TrackingNumberController;
use App\Http\Controllers\Api\User\AuthController;
use App\Http\Controllers\Api\User\ChangeEmailController;
use App\Http\Controllers\Api\User\ChangePasswordController;
use App\Http\Controllers\Api\User\EmailVerificationController;
use App\Http\Controllers\Api\User\PhoneController;
use App\Http\Controllers\Api\User\RegisterController;
use App\Http\Controllers\Api\User\ResetPasswordController;
use App\Http\Controllers\Api\User\TokenController;
use App\Http\Controllers\Api\User\UserController;
use App\Http\Controllers\Api\Warehouse\WarehouseController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Backend\Testutil\DealController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::group(
    ['middleware' => ['json.formatter']],
    function () {
        Route::get('config', ConfigController::class);
    }
);

Route::group(
    ['middleware' => ['json.formatter']],
    function () {
        Route::group(
            ['prefix' => 'user'],
            function () {
                Route::group(
                    ['middleware' => ['api.authorised.group']],
                    function () {
                        Route::get('current', [UserController::class, 'getCurrent'])->name('getCurrent');
                        Route::put('current', [UserController::class, 'updateCurrent'])->name('updateCurrent');
                        Route::post('logout', [AuthController::class, 'logout'])->name('logoutUser');
                        Route::post('change-password', [ChangePasswordController::class, 'changePassword'])->name(
                            'updatePassword'
                        );
                        Route::post('{user:id}/change-password', [ChangePasswordController::class, 'changeUserPassword'])->name(
                            'updateUserPassword'
                        );
                        Route::post('change-email', [ChangeEmailController::class, 'changeEmail'])->name('updateEmail');
                        Route::post('create', [RegisterController::class, 'createUser'])->name('createUser');
                        Route::get('list', [UserController::class, 'list'])->name('listUser');
                        Route::get('list/export', [UserController::class, 'export'])->name('exportUser');
                        Route::post('enable', [UserController::class, 'enableUser'])->name('enableUser');
                        Route::get('{id}', [UserController::class, 'getUser'])->name('getUser');
                        Route::put('{user:id}', [UserController::class, 'updateUser'])->name('updateUser');
                        Route::group(['prefix' => 'phone'], function() {
                            Route::post('send-code', [PhoneController::class, 'sendVerificationCode'])->middleware(
                                ['throttle:sendCode']
                            );
                            Route::post('verify-code', [PhoneController::class, 'verifyPhone']);
                        });
                        Route::delete('', [UserController::class, 'deleteUser'])->name('deleteUser');
                    }
                );
                Route::post('register', [RegisterController::class, 'register']);
                Route::post('login', [AuthController::class, 'login']);
                Route::post('send-code', [AuthController::class, 'sendVerificationCode'])->middleware(
                    ['throttle:sendCode']
                );
                Route::post('verify-code', [AuthController::class, 'verifyCode']);
                Route::post('recovery-password', [ResetPasswordController::class, 'recoveryPassword']);
                Route::post('new-password', [ResetPasswordController::class, 'newPassword']);
                Route::post('verify-token', [TokenController::class, 'verifyToken']);
                Route::post('set-password', [ResetPasswordController::class, 'setPassword']);
            }
        );
        Route::group(
            ['prefix' => 'pages'],
            function () {
                Route::get('', [StaticPageController::class, 'index']);
                Route::get('{slug}', [StaticPageController::class, 'view']);
            }
        );
        Route::group(
            ['prefix' => 'email'],
            function () {
                Route::post('resend', [EmailVerificationController::class, 'resend']);
                Route::post('verification', [EmailVerificationController::class, 'verification']);
                Route::post('verify-new', [EmailVerificationController::class, 'verifyNew']);
                Route::post('check', [EmailVerificationController::class, 'check']);
            }
        );
        Route::group(
            ['prefix' => 'phone'],
            function () {
                Route::post('check', [PhoneController::class, 'check']);
            }
        );
        Route::group(
            ['prefix' => 'geo'],
            function () {
                Route::get('states', [GeoController::class, 'states']);
                Route::get('countries', [GeoController::class, 'countries']);
            }
        );

        Route::group(
            ['prefix' => 'warehouse'],
            function () {
                Route::group(
                    ['middleware' => ['api.authorised.group', 'logActions']],
                    function () {
                        Route::get('', [WarehouseController::class, 'list'])->name('listWarehouse');
                        Route::get('{id}', [WarehouseController::class, 'view'])->name('viewWarehouse');
                        Route::get('{warehouse}/inventory', [WarehouseController::class, 'inventory'])->name('inventoryWarehouse');
                        Route::get('{warehouse}/inventory/export', [WarehouseController::class, 'exportInventory'])->name('inventoryWarehouseExport');
                        Route::put('{warehouse}', [WarehouseController::class, 'update'])->name('updateWarehouse');
                        Route::post('', [WarehouseController::class, 'create'])->name('createWarehouse');
                        Route::post('enable', [WarehouseController::class, 'enableWarehouse'])->name('enableWarehouse');
                        Route::delete('', [WarehouseController::class, 'delete'])->name('deleteWarehouse');
                    }
                 );
            }
        );

        Route::group(
            ['prefix' => 'box-type'],
            function () {
                Route::group(
                    ['middleware' => ['api.authorised.group']],
                    function () {
                        Route::get('', [BoxTypeController::class, 'list'])->name('listBoxType');
                        Route::get('{boxType}', [BoxTypeController::class, 'view'])->name('viewBoxType');
                        Route::put('{boxType}', [BoxTypeController::class, 'update'])->name('updateBoxType');
                        Route::post('', [BoxTypeController::class, 'create'])->name('createBoxType');
                        Route::delete('{boxType}', [BoxTypeController::class, 'delete'])->name('deleteBoxType');
                    }
                );
            }
        );

        Route::group(
            ['prefix' => 'item'],
            function () {
                Route::group(
                    ['middleware' => ['api.authorised.group', 'logActions']],
                    function () {
                        Route::post('', [ItemController::class, 'create'])->name('createItem');
                        Route::post('enable', [ItemController::class, 'enableItem'])->name('enableItem');
                        Route::get('', [ItemController::class, 'list'])->name('listItem');
                        Route::get('export', [ItemController::class, 'export'])->name('exportItem');
                        Route::get('check-upc', [ItemController::class, 'checkUpc'])->name('checkUpc');
                        Route::get('{item}', [ItemController::class, 'view'])->name('viewItem');
                        Route::get('{item}/inventory', [ItemController::class, 'inventory'])->name('inventoryItem');
                        Route::post('{item}/recalculate-cost', [ItemController::class, 'recalculateCost'])->name('recalculateItem');
                        Route::get('{item}/barcode', [ItemController::class, 'exportBarcode'])->name('exportBarcode');
                        Route::delete('', [ItemController::class, 'delete'])->name('deleteItem');
                        Route::put('{item}', [ItemController::class, 'update'])->name('updateItem');
                    }
                );
            }
        );

        Route::group(
            ['prefix' => 'inventory-adjustment'],
            function () {
                Route::group(
                    ['middleware' => ['api.authorised.group', 'logActions']],
                    function () {
                        Route::get('', [InventoryAdjustmentController::class, 'list'])->name('listInventoryAdjustment');
                        Route::get('export', [InventoryAdjustmentController::class, 'export'])->name('exportInventoryAdjustment');
                        Route::post('', [InventoryAdjustmentController::class, 'create'])->name(
                            'createInventoryAdjustment'
                        );
                        Route::get('total', [InventoryAdjustmentController::class, 'total'])->name(
                            'totalInventoryAdjustment'
                        );
                        Route::delete('', [InventoryAdjustmentController::class, 'delete'])->name(
                            'deleteInventoryAdjustment'
                        );
                        Route::put('{inventoryAdjustment}', [InventoryAdjustmentController::class, 'update'])->name(
                            'updateInventoryAdjustment'
                        );
                    }
                );
            }
        );

        Route::group(
            ['prefix' => 'serial'],
            function () {
                Route::group(
                    ['middleware' => ['api.authorised.group', 'logActions']],
                    function () {
                        Route::get('', [SerialController::class, 'list'])->name('listSerial');
                        Route::get('export', [SerialController::class, 'export'])->name('exportSerial');
                        Route::post('', [SerialController::class, 'create'])->name('createSerial');
                        Route::put('{serial}', [SerialController::class, 'update'])->name('updateSerial');
                        Route::delete('', [SerialController::class, 'delete'])->name('deleteSerial');
                    }
                );
            }
        );

        Route::group(
            ['prefix' => 'tracking-number'],
            function () {
                Route::group(
                    ['middleware' => ['api.authorised.group', 'logActions']],
                    function () {
                        Route::get('', [TrackingNumberController::class, 'list'])->name('listTrackingNumber');
                        Route::get('export', [TrackingNumberController::class, 'export'])->name('exportTrackingNumber');
                        Route::get('total', [TrackingNumberController::class, 'total'])->name('totalTrackingNumber');
                        Route::get('{item}', [TrackingNumberController::class, 'view'])->name('viewTrackingNumber');
                        Route::get('{item}/package-item', [TrackingNumberController::class, 'packageItems'])->name('packageItemsTrackingNumber');
                        Route::post('', [TrackingNumberController::class, 'create'])->name(
                            'createTrackingNumber'
                        )->middleware(
                            ['throttle:createTrackingNumber']
                        );
                        Route::post('reject', [TrackingNumberController::class, 'reject'])->name(
                            'rejectTrackingNumber'
                        );
                        Route::delete('', [TrackingNumberController::class, 'delete'])->name('deleteTrackingNumber');
                        Route::put('{item}', [TrackingNumberController::class, 'update'])->name('updateTrackingNumber');
                    }
                );
            }
        );

        Route::group(
            ['prefix' => 'image'],
            function () {
                Route::group(
                    ['middleware' => ['api.authorised.group']],
                    function () {
                        Route::post('', [ImageController::class, 'create'])->name('createImage');
                    }
                );
            }
        );

        Route::group(
            ['prefix' => 'download'],
            function () {
                Route::group(
                    ['middleware' => ['api.authorised.group', 'cors']],
                    function () {
                        Route::post('', [DownloadController::class, 'download'])->name('downloadFile');
                    }
                );
            }
        );

        Route::group(
            ['prefix' => 'receipt'],
            function () {
                Route::group(
                    ['middleware' => ['api.authorised.group', 'logActions']],
                    function () {
                        Route::post('', [ReceiptController::class, 'create'])->name('createReceipt');
                        Route::post('item', [ReceiptItemController::class, 'create'])->name('createReceiptItem');
                        Route::post('deal', [ReceiptDealController::class, 'create'])->name('createReceiptDeal');
                        Route::get('', [ReceiptController::class, 'search'])->name('searchReceipt');
                        Route::put('{item}', [ReceiptController::class, 'update'])->name('updateReceipt');
                    }
                );
            }
        );

        Route::group(
            ['prefix' => 'receiving'],
            function () {
                Route::group(
                    ['middleware' => ['api.authorised.group', 'logActions']],
                    function () {
                        Route::get('', [ReceivingController::class, 'list'])->name('listReceiving');
                        Route::get('export', [ReceivingController::class, 'export'])->name('listReceivingExport');
                        Route::get('export-xls', [ReceivingController::class, 'exportXls'])->name('listReceivingExportXls');
                        Route::get('total', [ReceivingController::class, 'total'])->name('totalReceiving');
                        Route::get('{item}', [ReceivingController::class, 'view'])->name('viewReceiving');
                        Route::get('{item}/pdf', [ReceivingController::class, 'exportPdf'])->name('exportReceivingPdf');
                        Route::put('{item}', [ReceivingController::class, 'update'])->name('updateReceiving');
                        Route::post('', [ReceivingController::class, 'create'])->name('createReceiving');
                        Route::patch('{item}/switch', [ReceivingController::class, 'switch'])->name('switchReceiving');
                        Route::get('{item}/package-items', [ReceivingController::class, 'packageItems'])->name('packageItemsReceiving');
                        Route::post('', [ReceivingController::class, 'create'])->name('createReceiving');
                        Route::delete('', [ReceivingController::class, 'delete'])->name('deleteReceiving');
                    }
                );
            }
        );

        Route::group(
            ['prefix' => 'payment'],
            function () {
                Route::group(
                    ['middleware' => ['api.authorised.group', 'logActions']],
                    function () {
                        Route::get('export', [PaymentController::class, 'export'])->name('listPaymentExport');
                        Route::get('balance', [PaymentController::class, 'balance'])->name('balancePayment');
                        Route::get('total', [PaymentController::class, 'total'])->name('totalPayment');
                        Route::get('export-pdf', [PaymentController::class, 'exportPdfBulk'])->name('exportPaymentPdfBulk');
                        Route::get('{item}', [PaymentController::class, 'view'])->name('viewPayment');
                        Route::get('{item}/export', [PaymentController::class, 'exportPdfXls'])->name('exportPayment');
                        Route::post('', [PaymentController::class, 'create'])->name('createPayment');
                        Route::post('change-order-all', [PaymentController::class, 'changePaymentOrderAll'])->name('changePaymentOrderAll');
                        Route::post('bulk', [PaymentController::class, 'changePaymentBulk'])->name('changePaymentBulk');
                        Route::get('', [PaymentController::class, 'list'])->name('listPayment');
                        Route::delete('{item}', [PaymentController::class, 'delete'])->name('deletePayment');
                        Route::put('{item}', [PaymentController::class, 'update'])->name('updatePayment');
                        Route::patch('{item}/change-order', [PaymentController::class, 'changePaymentOrder'])->name('changePaymentOrder');
                        Route::patch('{item}', [PaymentController::class, 'change'])->name('changePayment');
                    }
                );
            }
        );

        Route::group(
            ['prefix' => 'invoice'],
            function () {
                Route::group(
                    ['middleware' => ['api.authorised.group', 'logActions']],
                    function () {
                        Route::get('', [InvoiceController::class, 'list'])->name('listInvoice');
                        Route::get('export', [InvoiceController::class, 'export'])->name('listInvoiceExport');
                        Route::get('total', [InvoiceController::class, 'total'])->name('totalInvoice');
                        Route::get('{item}', [InvoiceController::class, 'view'])->name('viewInvoice');
                        Route::get('{item}/pdf', [InvoiceController::class, 'exportPdf'])->name('exportInvoicePdf');
                        Route::get('{item}/package-slip', [InvoiceController::class, 'exportPackageSlip'])->name('exportInvoicePackageSlip');
                        Route::get('{item}/package-items', [InvoiceController::class, 'packageItems'])->name('packageItemsInvoice');
                        Route::delete('', [InvoiceController::class, 'delete'])->name('deleteInvoice');
                        Route::post('', [InvoiceController::class, 'create'])->name('createInvoice');
                        Route::put('{item}', [InvoiceController::class, 'update'])->name('updateInvoice');
                    }
                );
            }
        );

        Route::group(
            ['prefix' => 'invoice-tracking-number'],
            function () {
                Route::group(
                    ['middleware' => ['api.authorised.group', 'logActions']],
                    function () {
                        Route::delete('{item}', [InvoiceTrackingNumberController::class, 'delete'])->name('deleteInvoiceTracking');
                        Route::post('', [InvoiceTrackingNumberController::class, 'create'])->name('createInvoiceTracking');
                    }
                );
            }
        );

        Route::group(
            ['prefix' => 'backup'],
            function () {
                Route::group(
                    ['middleware' => ['api.authorised.group']],
                    function () {
                        Route::get('{item}', [BackupTaskController::class, 'view'])->name('viewBackup');
                        Route::get('', [BackupTaskController::class, 'list'])->name('listBackup');
                        Route::post('', [BackupTaskController::class, 'create'])->name('createBackup');
                        Route::post('restore', [BackupTaskController::class, 'restore'])->name('restoreBackup');
                        Route::delete('', [BackupTaskController::class, 'delete'])->name('deleteBackup');
                    }
                );
            }
        );

        Route::group(
            ['prefix' => 'credits-and-charges'],
            function () {
                Route::group(
                    ['middleware' => ['api.authorised.group', 'logActions']],
                    function () {
                        Route::post('', [CreditChargeController::class, 'create'])->name('createCreditCharge');
                        Route::put('{item}', [CreditChargeController::class, 'update'])->name('updateCreditCharge');
                        Route::get('export', [CreditChargeController::class, 'export'])->name('exportCreditCharge');
                        Route::get('total', [CreditChargeController::class, 'total'])->name('totalCreditCharge');
                        Route::get('{item}', [CreditChargeController::class, 'view'])->name('viewCreditCharge');
                        Route::get('', [CreditChargeController::class, 'list'])->name('listCreditCharge');
                        Route::delete('', [CreditChargeController::class, 'delete'])->name('deleteCreditCharge');
                    }
                );
            }
        );

        Route::group(
            ['prefix' => 'search'],
            function () {
                Route::group(
                    ['middleware' => ['api.authorised.group']],
                    function () {
                        Route::get('', [SearchController::class, 'search'])->name('generalSearch');
                    }
                );
            }
        );

        Route::group(
            ['prefix' => 'ticket'],
            function () {
                Route::group(
                    ['middleware' => ['api.authorised.group']],
                    function () {
                        Route::get('export', [TicketController::class, 'export'])->name('exportTicket');
                        Route::post('', [TicketController::class, 'create'])->name('createTicket');
                        Route::patch('{ticket}/status', [TicketController::class, 'changeStatus'])->name('changeTicketStatus');
                        Route::post('type', [TicketController::class, 'createTicketType'])->name('createTicketType');
                        Route::get('', [TicketController::class, 'list'])->name('listTicket');
                        Route::get('type', [TicketController::class, 'listTicketType'])->name('listTicketType');
                        Route::get('{item}/files', [TicketController::class, 'listTicketFiles'])->name('listTicketFiles');
                        Route::delete('', [TicketController::class, 'delete'])->name('deleteTicket');
                        Route::delete('type', [TicketController::class, 'deleteType'])->name('deleteTicketType');
                        Route::get('{ticket}', [TicketController::class, 'view'])->name('viewTicket');
                        Route::get('{ticket}/history', [TicketController::class, 'ticketHistory'])->name('ticketHistoryList');
                        Route::post('{ticket}/history', [TicketController::class, 'createTicketHistory'])->name('ticketHistoryCreate');
                        Route::patch('{item}', [TicketController::class, 'change'])->name('changeTicket');
                        Route::put('{item}', [TicketController::class, 'update'])->name('updateTicket');
                        Route::put('history/{history}', [TicketController::class, 'updateTicketHistory'])->name('ticketHistoryUpdate');
                        Route::delete('history/{history}', [TicketController::class, 'deleteTicketHistory'])->name('ticketHistoryDelete');
                        Route::put('type/{id}', [TicketController::class, 'changeTicketType'])->name('changeTicketType');
                    }
                );
            }
        );

        Route::group(
            ['prefix' => 'file'],
            function () {
                Route::group(
                    ['middleware' => ['api.authorised.group']],
                    function () {
                        Route::post('', [FileController::class, 'upload'])->name('uploadFile');
                        Route::get('{item}', [FileController::class, 'view'])->name('viewFile');
                        Route::delete('', [FileController::class, 'delete'])->name('deleteFile');
                    }
                );
            }
        );

        Route::group(
            ['prefix' => 'saved-reply'],
            function () {
                Route::group(
                    ['middleware' => ['api.authorised.group']],
                    function () {
                        Route::get('', [SavedReplyController::class, 'list'])->name('savedReplyList');
                        Route::post('', [SavedReplyController::class, 'create'])->name('savedReplyCreate');
                        Route::put('{item}', [SavedReplyController::class, 'update'])->name('savedReplyUpdate');
                        Route::delete('{item}', [SavedReplyController::class, 'delete'])->name('savedReplyDelete');
                    }
                );
            }
        );

        Route::group(
            ['prefix' => 'return-task'],
            function () {
                Route::group(
                    ['middleware' => ['api.authorised.group']],
                    function () {
                        Route::get('', [ReturnTaskController::class, 'list'])->name('returnTaskList');
                        Route::get('export', [ReturnTaskController::class, 'export'])->name('returnTaskListExport');
                        Route::post('', [ReturnTaskController::class, 'create'])->name('returnTaskCreate');
                        Route::get('{returnTask}', [ReturnTaskController::class, 'view'])->name('returnTaskView');
                        Route::delete('{returnTask}', [ReturnTaskController::class, 'delete'])->name('returnTaskDelete');
                        Route::patch('{returnTask}', [ReturnTaskController::class, 'change'])->name('returnTaskChange');
                        Route::put('{returnTask}', [ReturnTaskController::class, 'update'])->name('returnTaskUpdate');
                        Route::post('{returnTask}/ticket', [ReturnTaskController::class, 'ticket'])->name('returnTaskCreateTicket');
                        Route::post('bulk', [ReturnTaskController::class, 'returnTaskStatusBulk'])->name('returnTaskStatusBulk');
                        Route::post('serial', [ReturnTaskController::class, 'createSerial'])->name('returnTaskSerialCreate');
                    }
                );
            }
        );

        Route::group(
            ['prefix' => 'rma'],
            function () {
                Route::group(
                    ['middleware' => ['api.authorised.group', 'logActions']],
                    function () {
                        Route::post('', [RmaTrackingNumberController::class, 'create'])->name('rmaCreate');
                        Route::patch('{rma}', [RmaTrackingNumberController::class, 'change'])->name('changeRma');
                        Route::delete('{item}', [RmaTrackingNumberController::class, 'delete'])->name('rmaDelete');
                    }
                );
            }
        );

        Route::group(
            ['prefix' => 'sellercloud'],
            function () {
                Route::group(
                    ['middleware' => 'api.authorised.group'],
                    function () {
                        Route::get('log/export', [SellercloudController::class, 'export'])
                            ->name('exportSellercloudLog');
                        Route::get('log', [SellercloudController::class, 'list'])->name('listSellercloud');
                        Route::post('sync', [SellercloudController::class, 'sync'])->name('syncSellercloud');
                    }
                );
            }
        );
        Route::prefix('deals')->group(function () {
            
            // Route::get('export', [DealController::class, 'export']);
            Route::get('export', [DealController::class, 'export'])->name('exportItem');
            Route::get('/', [DealController::class, 'index']); // Get list of deals
            Route::post('/', [DealController::class, 'store']); // Create a deal 
            Route::get('{deal_id}', [DealController::class, 'show']); // Get a single deal
            Route::put('{deal_id}', [DealController::class, 'update']); // Update a deal
            Route::delete('{deal_id}', [DealController::class, 'destroy']); // Delete a deal
            Route::patch('{deal_id}', [DealController::class, 'updateStatus']); // update active Status


            Route::post('send-email', [DealController::class, 'sendEmail']);

            Route::post('update-order', [DealController::class, 'updateOrder']);

             // ✅ CSV Export of all deals
            // Route::get('export', [DealController::class, 'export'])->name('exportDeal');
            // Route::get('export', [DealController::class, 'export']); // CSV Export (queued or immediate)
            // Route::get('{deal_id}/barcode', [DealController::class, 'exportBarcodeCsv']);
        });
    }
);

Route::get('swagger/json', [SwaggerController::class, 'json']);
