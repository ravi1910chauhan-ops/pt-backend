<?php

use App\Helpers\ConstantHelper;
use App\Http\Rules\Dimension;

return [
    /*
    |--------------------------------------------------------------------------
    | Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines contain the default error messages used by
    | the validator class. Some of these rules have multiple versions such
    | as the size rules. Feel free to tweak each of these messages here.
    |
    */

    'accepted' => 'The :attribute must be accepted.',
    'active_url' => 'The :attribute is not a valid URL.',
    'after' => ':attribute must be no greater than :date.',
    'after_or_equal' => 'The :attribute must be a date after or equal to :date.',
    'alpha' => 'The :attribute may only contain letters.',
    'alpha_dash' => 'The :attribute may only contain letters, numbers, dashes and underscores.',
    'alpha_num' => 'The :attribute may only contain letters and numbers.',
    'array' => 'The :attribute must be an array.',
    'before' => ':attribute must be no less than :date.',
    'before_or_equal' => 'The :attribute must be a date before or equal to :date.',
    'between' => [
        'numeric' => 'The :attribute must be between :min and :max.',
        'file' => 'The :attribute must be between :min and :max kilobytes.',
        'string' => 'The :attribute must be between :min and :max characters.',
        'array' => 'The :attribute must have between :min and :max items.',
    ],
    'boolean' => ':attribute must be either "true" or "false"',
    'confirmed' => 'The :attribute confirmation does not match.',
    'date' => 'The format of :attribute is invalid.',
    'date_equals' => 'The :attribute must be a date equal to :date.',
    'date_format' => 'The :attribute does not match the format :format.',
    'different' => 'The :attribute and :other must be different.',
    'digits' => 'The :attribute must be :digits digits.',
    'digits_between' => 'The :attribute must be between :min and :max digits.',
    'dimensions' => 'The :attribute has invalid image dimensions.',
    'distinct' => 'The :attribute field has a duplicate value.',
    'email' => ':attribute is not a valid email address.',
    'ends_with' => 'The :attribute must end with one of the following: :values',
    'exists' => ConstantHelper::VALIDATION_MESSAGE_ATTRIBUTE_IS_INVALID,
    'file' => 'The :attribute must be a file.',
    'filled' => 'The :attribute field must have a value.',
    'gt' => [
        'numeric' => ':attribute must be no greater than :value.',
        'file' => 'The file :attribute is too small. Its size cannot be smaller than :value.',
        'string' => ':attribute should contain at most :value character(s).',
        'array' => 'The :attribute must have more than :value items.',
    ],
    'gte' => [
        'numeric' => ':attribute must be no greater or equal than :value.',
        'file' => 'The file :attribute is too small. Its size cannot be smaller than :value.',
        'string' => ':attribute should contain at most or equal :value character(s).',
        'array' => 'The :attribute must have :value items or more.',
    ],
    'image' => 'The file :attribute is not an image.',
    'in' => 'The selected :attribute is invalid.',
    'in_array' => 'The :attribute field does not exist in :other.',
    'integer' => ':attribute must be an integer.',
    'ip' => ':attribute must be a valid IP address.',
    'ipv4' => ':attribute must not be an IPv4 address.',
    'ipv6' => ':attribute must not be an IPv6 address.',
    'json' => 'The :attribute must be a valid JSON string.',
    'lt' => [
        'numeric' => ':attribute must be no less than :value.',
        'file' => 'The file :attribute is too big. Its size cannot exceed :value kilobytes.',
        'string' => ':attribute should contain at least :value character(s).',
        'array' => 'The :attribute must have less than :value items.',
    ],
    'lte' => [
        'numeric' => ':attribute must be no less or equal than :value.',
        'file' => 'The file :attribute is too big. Its size cannot exceed :value kilobytes.',
        'string' => ':attribute should contain at least or equal :value character(s).',
        'array' => 'The :attribute must not have more than :value items.',
    ],
    'max' => [
        'numeric' => ':attribute must be no greater than :max.',
        'file' => 'The :attribute must not be greater than :max kilobytes.',
        'string' => ':attribute should contain at most :max character(s).',
        'array' => 'The :attribute may not have more than :max items.',
    ],
    'mimes' => 'Only files with these extensions are allowed: :values.',
    'mimetypes' => 'Only files with these MIME types are allowed: :values.',
    'min' => [
        'numeric' => ':attribute must be no less than :min.',
        'file' => 'The :attribute must be at least :min kilobytes.',
        'string' => ':attribute should contain at least :min character(s).',
        'array' => 'The :attribute must have at least :min items.',
    ],
    'not_in' => 'The selected :attribute is invalid.',
    'not_regex' => 'The :attribute format is invalid.',
    'numeric' => ':attribute must be a number.',
    'present' => 'The :attribute field must be present.',
    'regex' => ConstantHelper::VALIDATION_MESSAGE_ATTRIBUTE_IS_INVALID,
    'required' => ':attribute cannot be blank.',
    'required_if' => 'The :attribute field is required when :other is :value.',
    'required_unless' => 'The :attribute field is required unless :other is in :values.',
    'required_with' => 'The :attribute field is required when :values is present.',
    'required_with_all' => 'The :attribute field is required when :values are present.',
    'required_without' => 'The :attribute field is required when :values is not present.',
    'required_without_all' => 'The :attribute field is required when none of :values are present.',
    'same' => ':attribute must be equal to :other.',
    'size' => [
        'numeric' => 'The :attribute must be :size.',
        'file' => 'The :attribute must be :size kilobytes.',
        'string' => 'The :attribute must be :size characters.',
        'array' => 'The :attribute must contain :size items.',
    ],
    'starts_with' => 'The :attribute must start with one of the following: :values',
    'string' => 'The :attribute must be a string.',
    'timezone' => 'The :attribute must be a valid zone.',
    'unique' => ':attribute has already been taken.',
    'uploaded' => 'File upload failed.',
    'url' => ':attribute is not a valid link.',
    'uuid' => 'The :attribute must be a valid UUID.',
    'password' => ':attribute should contains at least 8 symbols with 1 upper case and 1 special character.',
    'phone_number_mask' => ':attribute must be in the format +XXXXXXXXXXX',
    'state_exists' => ConstantHelper::VALIDATION_MESSAGE_ATTRIBUTE_IS_INVALID,
    'country_exists' => ConstantHelper::VALIDATION_MESSAGE_ATTRIBUTE_IS_INVALID,
    'warehouse_can_be_deleted' => 'This warehouse cannot be deleted.',
    'warehouse_can_be_default' => 'This warehouse cannot be default.',
    'item_can_be_deleted' => 'This item cannot be deleted.',
    'user_can_be_deleted' => 'This user cannot be deleted.',
    'email_is_already_taken' => 'Email has already been taken.',
    'warehouse_unique' => 'Warehouse id has already been taken.',
    'unique_not_current' => ':attribute has already been taken.',
    'valid_dimension' => 'The dimension must be in the format 00.00-00.00-00.00.',
    'dimension_too_big' => 'The value of each measurement must be no greater than ' . Dimension::MAX_VALUE . '.',
    'tracking_not_found' => 'The tracking number was not found.',
    'tracking_already_used' => 'The tracking number is already used.',
    'tracking_rejected' => 'The tracking number is rejected. The package should be returned to the sender.',
    'different_buyers' => 'The :attribute are connected to different buyers.',
    'different_payment_buyer' => 'The receipt id is connected to a different Buyer.',
    'alpha_num' => ':attribute must contain only latin alphabet letters [a-z] and/or numbers [0-9].',
    'min_max_integer_min' => ':attribute must be no less than :value.',
    'min_max_integer_max' => ':attribute must be no greater than :value.',
    'serial_receipt' => 'The quantity of serial numbers is less than the quantity of items with SKU :sku.',
    'wholesale_receipt_error' => 'Only a wholesale buyer can be added to a purchase order.',
    'can_restore_backup' => 'The database you want to restore is not compatible with the current version of the system. To restore this backup, the previous version of the code must be redeployed. All the changes in the functionality and structure of the system after the date of the backup :value will be canceled. Please contact your system administrator if you still want to restore this backup.',
    'can_create_backup' => 'There is already a backup for today. Please try again next day.',
    'item_quantity_required' => 'There is no item :sku in the warehouse :warehouseId.',
    'can_change_payment' => 'The "Sent" payment can not be edited. Status can be changed to "Void".',
    'cant_change_void_payment' => 'You cannot edit "Void" payments.',
    'can_change_payment_bulk' => 'There are different types of checks in the processing status.',
    'can_change_payment_status' => 'This change of status is prohibited.',
    'can_export_payment_bulk' => 'For export select payment requests with the same type.',
    'serial_is_upc' => 'Scanned value is an existing UPC. Please scan a serial number.',
    'can_add_inactive_item' => 'The item is inactive and cannot be added.',
    'serial_received' => 'Serial :serial has already been added to the received item.',
    'serial_outgoing' => 'Serial :serial has already been added to the outgoing item',
    'return_task_status_bulk' => 'The selected :attribute is invalid.',
    'item_active' => 'The item is active.',
    'item_inactive' => 'The item is inactive.',
    'can_change_return_task_status' => 'This change of status is prohibited.',
    'item_serial_required' => 'Serial number is required for item :sku.',
    'serial_length_error' => 'The serial number must have :size characters.',
    'buyer_exists' => 'There is no buyer in the receipt :id.',
    'void_can_be' => 'The receipt cannot be void and verified at the same time.',
    'rma_tn_received' => 'The tracking number has already been received.',

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | Here you may specify custom validation messages for attributes using the
    | convention "attribute.rule" to name the lines. This makes it quick to
    | specify a specific custom language line for a given attribute rule.
    |
    */

    'custom' => [
        'attribute-name' => [
            'rule-name' => 'custom-message',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Attributes
    |--------------------------------------------------------------------------
    |
    | The following language lines are used to swap attribute place-holders
    | with something more reader friendly such as E-Mail Address instead
    | of "email". This simply helps us make messages a little cleaner.
    |
    */

    'attributes' => [
        'items.*.quantity' => 'Quantity',
        'items.*.cost' => 'Cost',
        'items.*.commission' => 'Commission',
        'items.*.serials' => 'Serials',
        'items.*.price' => 'Price',
        'backend' => [
            'access' => [
                'permissions' => [
                    'associated_roles' => 'Associated Roles',
                    'dependencies' => 'Dependencies',
                    'display_name' => 'Display Name',
                    'group' => 'Group',
                    'group_sort' => 'Group Sort',

                    'groups' => [
                        'name' => 'Group Name',
                    ],

                    'name' => 'Name',
                    'first_name' => ConstantHelper::MESSAGE_FIRST_NAME,
                    'last_name' => ConstantHelper::MESSAGE_LAST_NAME,
                    'system' => 'System',
                ],

                'roles' => [
                    'associated_permissions' => 'Associated Permissions',
                    'name' => 'Name',
                    'sort' => 'Sort',
                ],

                'users' => [
                    'active' => 'Active',
                    'associated_roles' => 'Associated Roles',
                    'confirmed' => 'Confirmed',
                    'email' => 'E-mail Address',
                    'name' => 'Name',
                    'last_name' => ConstantHelper::MESSAGE_LAST_NAME,
                    'first_name' => ConstantHelper::MESSAGE_FIRST_NAME,
                    'other_permissions' => 'Other Permissions',
                    'password' => 'Password',
                    'password_confirmation' => 'Password Confirmation',
                    'send_confirmation_email' => 'Send Confirmation E-mail',
                    'timezone' => 'Timezone',
                    'language' => 'Language',
                ],
            ],
        ],

        'frontend' => [
            'avatar' => 'Avatar Location',
            'email' => 'E-mail Address',
            'first_name' => ConstantHelper::MESSAGE_FIRST_NAME,
            'last_name' => ConstantHelper::MESSAGE_LAST_NAME,
            'name' => 'Full Name',
            'password' => 'Password',
            'password_confirmation' => 'Password Confirmation',
            'phone' => 'Phone',
            'message' => 'Message',
            'new_password' => 'New Password',
            'new_password_confirmation' => 'New Password Confirmation',
            'old_password' => 'Old Password',
            'timezone' => 'Timezone',
            'language' => 'Language',
        ],
    ],
];
