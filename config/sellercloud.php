<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

return [
   'username' => env('SELLERCLOUD_USERNAME'),
   'password' => env('SELLERCLOUD_PASSWORD'),
   'apiUrl' => env('SELLERCLOUD_API_URL'),
   'defaultCompanyId' => env('SELLERCLOUD_DEFAULT_COMPANY_ID'),
   'companyIds' => env('SELLERCLOUD_COMPANY_IDS', [env('SELLERCLOUD_DEFAULT_COMPANY_ID')]),
   'defaultVendorId' => env('SELLERCLOUD_DEFAULT_VENDOR_ID'),
   'syncStartDate' => time() - 604800,
   'defaultBuyerId' => env('SELLERCLOUD_DEFAULT_BUYER_ID'),
   'defaultCreatedByUserId' => env('SELLERCLOUD_DEFAULT_CREATED_BY_USER_ID'),
   'defaultWarehouseId' => env('SELLERCLOUD_DEFAULT_WAREHOUSE_ID'),
    // for Seaford warehouse we need to send bin ids for purchase orders
   'warehouseWithBin' => env('SELLERCLOUD_WAREHOUSE_WITH_BIN'),
    // for Seaford warehouse we need to send bin ids for purchase orders
   'warehouseBinId' => env('SELLERCLOUD_WAREHOUSE_BIN_ID'),
    // Date only starting from which invoices should be synced
    // client asked to add this date because starting from this date they initiated new inventory count method...
   'invoicesShippedFromDate' => "2024-03-19",
    // Date only starting from which receipts should be synced
    // client asked to add this date because starting from this date they initiated new inventory count method...
   'receiptsCreatedFromDate' => "2024-03-19",
   'defaultTz' => env('SELLERCLOUD_DEFAULT_TZ'),
];
