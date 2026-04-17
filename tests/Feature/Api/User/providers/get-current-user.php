<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */

use App\Models\Auth\User;

$user_view = "can_user_view";
$user_update = "can_user_update";
$user_list = "can_user_list";
$user_create = "can_user_create";
$email_update = "can_email_update";
$password_update = "can_password_update";
$current_view = "can_current_view";
$current_update = "can_current_update";
$warehouse_list = "can_warehouse_list";
$warehouse_create = "can_warehouse_create";
$warehouse_delete = "can_warehouse_delete";
$warehouse_view = "can_warehouse_view";
$warehouse_update = "can_warehouse_update";
$item_create = "can_item_create";
$item_delete = "can_item_delete";
$item_view = "can_item_view";
$item_update = "can_item_update";
$item_list = "can_item_list";
$inventory_list = "can_inventory_list";
$inventory_delete ="can_inventory_delete";
$inventory_update =  "can_inventory_update";
$inventory_create = "can_inventory_create";
$serial_list = "can_serial_list";
$serial_delete = "can_serial_delete";
$serial_update = "can_serial_update";
$serial_create = "can_serial_create";
$tracking_list = "can_tracking_list";
$tracking_view = "can_tracking_view";
$tracking_update = "can_tracking_update";
$tracking_delete = "can_tracking_delete";
$tracking_list_own = "can_tracking_listOwn";
$tracking_view_own ="can_tracking_viewOwn";
$tracking_delete_own = "can_tracking_deleteOwn";
$tracking_create = "can_tracking_create";

// New deal permissions
$deal_create = "can_deal_create";
$deal_export = "can_deal_export";
$deal_details = "can_deal_details";
$deal_list = "can_deal_list";
$deal_list_filter = "can_deal_list_filter";
$deal_delete = "can_deal_delete";
$deal_view = "can_deal_view";

$string_type = 'string|null';

return [
    'current' => [
        [
            'dataComment' => 'Get current user',
            'request' => [],
            'response' => [],
            'responseType' => [
                'code' => 'integer',
                'status' => 'string',
                'message' => 'string',
                'result.userId' => 'integer',
                'result.role' => 'integer',
                'result.email' => 'string',
                'result.wholesaler' => 'boolean',
                'result.firstName' => 'string',
                'result.lastName' => 'string',
                'result.businessName' => $string_type,
                'result.dateOfBirth' => $string_type,
                'result.socialSecurity' => $string_type,
                'result.address' => 'string',
                'result.apt' => 'string',
                'result.city' => 'string',
                'result.state' => 'string',
                'result.country' => 'string',
                'result.zip' => 'string',
                'result.cellPhone' => 'string',
                'result.workPhone' => 'string',
                'result.emailVerified' => 'boolean',
                'result.phoneVerified' => 'boolean',
                'result.notificationsReceiving' => 'boolean',
                'result.totalLogins' => 'integer',
                'result.status' => 'integer',
                'result.disabled' => 'boolean',
                'result.referralSource' => 'string',
                'result.reasonForJoin' => 'integer',
                'result.createdBy' => 'integer',
                'result.createdAt' => 'integer',
                'result.updatedAt' => 'integer',
                'result.achInfo' => 'string|null',
                'result.permissions' => 'array'
            ],
            'permission' => [
                User::ROLE_ADMIN => [
                    $user_view,
                    $user_update,
                    $user_list,
                    $user_create,
                    $email_update,
                    $password_update,
                    $current_view,
                    $current_update,
                    $warehouse_list,
                    $warehouse_create,
                    $warehouse_delete,
                    $warehouse_view,
                    $warehouse_update,
                    $item_create,
                    $item_delete,
                    $item_view,
                    $item_update,
                    $item_list,
                    $inventory_list,
                    $inventory_delete,
                    $inventory_update,
                    $inventory_create,
                    $serial_list,
                    $serial_delete,
                    $serial_update,
                    $serial_create,
                    $tracking_list,
                    $tracking_view,
                    $tracking_update,
                    $tracking_delete,
                    // Adding deal permissions for Admin
                    $deal_create,
                    $deal_export,
                    $deal_details,
                    $deal_list,
                    $deal_list_filter,
                    $deal_delete,
                    $deal_view
                ],
                User::ROLE_MANAGER => [
                    $user_view,
                    $user_update,
                    $user_list,
                    $user_create,
                    $email_update,
                    $password_update,
                    $current_view,
                    $current_update,
                    $warehouse_list,
                    $warehouse_create,
                    $warehouse_delete,
                    $warehouse_view,
                    $warehouse_update,
                    $item_create,
                    $item_delete,
                    $item_view,
                    $item_update,
                    $item_list,
                    $inventory_list,
                    $inventory_delete,
                    $inventory_update,
                    $inventory_create,
                    $serial_list,
                    $serial_delete,
                    $serial_update,
                    $serial_create,
                    $tracking_list,
                    $tracking_view,
                    $tracking_update,
                    $tracking_delete,
                    // Adding deal permissions for Manager
                    $deal_create,
                    $deal_export,
                    $deal_details,
                    $deal_list,
                    $deal_list_filter,
                    $deal_delete,
                    $deal_view
                ],
                User::ROLE_BUYER => [
                    $email_update,
                    $password_update,
                    $current_view,
                    $current_update,
                    $tracking_list,
                    $tracking_view,
                    $tracking_update,
                    $tracking_delete,
                    $tracking_list_own,
                    $tracking_view_own,
                    $tracking_delete_own,
                    $tracking_create,
                    // Adding deal permissions for Buyer
                    $deal_view,
                    $deal_list
                ],
                User::ROLE_RECEIVER => [
                    $email_update,
                    $password_update,
                    $current_view,
                    $current_update
                ],
            ],
        ]
    ]
];