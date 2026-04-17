<?php

namespace App\Validators;

use App\Exceptions\ErrorMessage;
use App\Exceptions\MessagesList;

/**
 * Class ErrorList
 * @package rest\components\validation
 * @codingStandardsIgnoreFile Generic.Files.LineLength.MaxExceeded
 */
class ErrorList
{
    public const ERR_BASIC = 1000;

    public const EMAIL_INVALID = 1010;

    public const DATE_INVALID = 1020;
    public const DATE_TOO_SMALL = 1021;
    public const DATE_TOO_BIG = 1022;

    public const FILE_INVALID = 1030;

    public const FILE_WRONG_EXTENSION = 1034;
    public const FILE_TOO_BIG = 1035;
    public const FILE_TOO_SMALL = 1036;
    public const FILE_WRONG_MIME_TYPE = 1037;

    public const IMAGE_INVALID = 1040;
    public const IMAGE_UNDER_WIDTH = 1041;
    public const IMAGE_UNDER_HEIGHT = 1042;
    public const IMAGE_OVER_WIDTH = 1043;
    public const IMAGE_OVER_HEIGHT = 1044;

    public const NUMBER_INVALID = 1050;
    public const NUMBER_INTEGER_ONLY = 1051;
    public const NUMBER_TOO_SMALL = 1052;
    public const NUMBER_TOO_BIG = 1053;

    public const REQUIRED_INVALID = 1060;
    public const REQUIRED_VALUE = 1061;

    public const REGULAR_EXPRESSION_INVALID = 1070;

    public const STRING_INVALID = 1080;
    public const STRING_TOO_SHORT = 1081;
    public const STRING_TOO_LONG = 1082;
    public const STRING_NOT_EQUAL = 1083;

    public const URL_INVALID = 1090;

    public const BOOLEAN_INVALID = 1100;

    public const COMPARE_EQUAL = 1110;
    public const COMPARE_NOT_EQUAL = 1111;
    public const COMPARE_GREATER_THEN = 1112;
    public const COMPARE_GREATER_OR_EQUAL = 1113;
    public const COMPARE_LESS_THEN = 1114;
    public const COMPARE_LESS_OR_EQUAL = 1115;

    public const IN_INVALID = 1120;

    public const IP_INVALID = 1130;
    public const IP_V6_NOT_ALLOWED = 1131;
    public const IP_V4_NOT_ALLOWED = 1132;
    public const IP_WRONG_CIDR = 1133;
    public const IP_NO_SUBNET = 1134;
    public const IP_HAS_SUBNET = 1135;
    public const IP_NOT_IN_RANGE = 1136;

    public const UNIQUE_INVALID = 1150;
    public const UNIQUE_COMBO_INVALID = 1151;

    public const EXIST_INVALID = 1160;

    public const REQUIRED_WHEN_NOT_PRESENT = 1165;
    public const REQUIRED_WHEN_IS = 1166;

    public const REQUIRED_DIGITS = 1167;

    public const PHONE_NUMBER_INVALID = 1170;
    public const PASSWORD_INVALID = 1180;

    // Custom errors
    public const CAPTCHA_INVALID = 1140;
    public const CREDENTIALS_INVALID = 1200;
    public const ENTITY_BLOCKED = 1210;
    public const ENTITY_IS_WRONG = 1220;
    public const SAME_CURRENT_PASSWORD_AND_NEW_PASSWORD = 1230;
    public const EMAIL_NOT_CONFIRMED = 1240;
    public const PHONE_NOT_CONFIRMED = 1241;
    public const LINK_NOT_AVAILABLE_ANYMORE = 1261;
    public const EMAIL_HAS_BEEN_ALREADY_TAKEN = 1262;
    public const WAREHOUSE_CANNOT_BE_DELETED = 1263;
    public const DATE_WRONG_FORMAT = 1264;
    public const VALID_DIMENSION = 1270;
    public const STRING_SIZE = 1271;
    public const RECEIPT_TRACKING_ERROR = 1271;
    public const ARRAY_INVALID = 1272;
    public const USER_CANNOT_BE_DELETED = 1273;

    public const TRACKING_NUMBER_NOT_FOUND = 1280;
    public const ALPHA_NUM = 1281;
    public const WAREHOUSE_CANNOT_BE_DEFAULT = 1282;
    public const RECEIPT_SERIAL_ERROR = 1283;
    public const CAN_RESTORE_BACKUP = 1290;
    public const CAN_CREATE_BACKUP = 1291;
    public const ITEM_QUANTITY_REQUIRED = 1295;
    public const CANT_EDIT_PAYMENT = 1296;
    public const CANT_CHANGE_VOID_PAYMENT = 1297;
    public const CANT_CHANGE_VOID_PAYMENT_BULK = 1298;
    public const CANT_CHANGE_VOID_PAYMENT_STATUS = 1299;
    public const PAYMENT_TYPE_NOT_EXPORTABLE = 1300;
    public const PAYMENT_CAN_EXPORT_BULK = 1301;
    public const ITEM_CANNOT_BE_DELETED = 1302;
    public const DIGITS_BETWEEN = 1303;
    public const INACTIVE_ITEM_CANNOT_BE_ADDED = 1304;
    public const INVALID_RETURN_TASK_IDS_STATUS = 1401;
    public const VOID_CAN_BE = 1308;
    public const RMA_TN_RECEIVED = 1309;

    public const THIRD_PARTY_NOT_DOCUMENTED_ERROR = 3000;

    //facebook oauth error
    public const FACEBOOK_INVALID_APP_SECRET = 3101;
    public const FACEBOOK_ERROR_TOKEN_VALIDATION = 3102;
    public const FACEBOOK_INVALID_OAUTH_TOKEN = 3103;
    public const FACEBOOK_MALFORMED_ACCESS_TOKEN = 3104;

    //linkedin oauth error
    public const LINKEDIN_INVALID_OAUTH_TOKEN = 3203;

    //google oauth error
    public const GOOGLE_INVALID_OAUTH_TOKEN = 3303;

    //twitter oauth error
    public const TWITTER_INVALID_OAUTH_TOKEN = 3403;

    public const VALIDATOR_ERRORS = [
        'validation.integer' => self::NUMBER_INTEGER_ONLY,
        'validation.numeric' => self::NUMBER_INVALID,
        'validation.date' => self::DATE_INVALID,
        'validation.before' => self::DATE_TOO_SMALL,
        'validation.after' => self::DATE_TOO_BIG,
        'validation.email' => self::EMAIL_INVALID,
        'validation.min.string' => self::STRING_TOO_SHORT,
        'validation.max.string' => self::STRING_TOO_LONG,
        'validation.min.numeric' => self::NUMBER_TOO_SMALL,
        'validation.max.numeric' => self::NUMBER_TOO_BIG,
        'validation.string' => self::STRING_INVALID,
        'validation.file' => self::FILE_INVALID,
        'validation.file.gte' => self::FILE_TOO_BIG,
        'validation.file.gt' => self::FILE_TOO_BIG,
        'validation.file.lte' => self::FILE_TOO_SMALL,
        'validation.file.lt' => self::FILE_TOO_SMALL,
        'validation.mimetypes' => self::FILE_WRONG_MIME_TYPE,
        'validation.regex' => self::REGULAR_EXPRESSION_INVALID,
        'validation.required' => self::REQUIRED_VALUE,
        'validation.image' => self::IMAGE_INVALID,
        'validation.url' => self::URL_INVALID,
        'validation.ip' => self::IP_INVALID,
        'validation.ipv4' => self::IP_V4_NOT_ALLOWED,
        'validation.ipv6' => self::IP_V6_NOT_ALLOWED,
        'validation.boolean' => self::BOOLEAN_INVALID,
        'validation.unique' => self::UNIQUE_INVALID,
        'validation.exists' => self::EXIST_INVALID,
        'validation.in' => self::IN_INVALID,
        'validation.phone_number_mask' => self::PHONE_NUMBER_INVALID,
        'validation.password' => self::PASSWORD_INVALID,
        'validation.same' => self::COMPARE_EQUAL,
        'validation.custom_exists' => self::LINK_NOT_AVAILABLE_ANYMORE,
        'validation.required_without' => self::REQUIRED_WHEN_NOT_PRESENT,
        'validation.required_if' => self::REQUIRED_WHEN_IS,
        'validation.state_exists' => self::EXIST_INVALID,
        'validation.digits' => self::REQUIRED_DIGITS,
        'validation.digits_between' => self::DIGITS_BETWEEN,
        'validation.country_exists' => self::EXIST_INVALID,
        'validation.email_exists' => self::EXIST_INVALID,
        'validation.warehouse_can_be_deleted' => self::WAREHOUSE_CANNOT_BE_DELETED,
        'validation.warehouse_can_be_default' => self::WAREHOUSE_CANNOT_BE_DEFAULT,
        'validation.date_format' => self::DATE_WRONG_FORMAT,
        'validation.email_is_already_taken' => self::UNIQUE_INVALID,
        'validation.warehouse_unique' => self::UNIQUE_INVALID,
        'validation.unique_not_current' => self::UNIQUE_INVALID,
        'validation.valid_dimension' => self::VALID_DIMENSION,
        'validation.size.string' => self::STRING_SIZE,
        'validation.mimes' => self::FILE_WRONG_MIME_TYPE,
        'validation.max.file' => self::FILE_TOO_BIG,
        'validation.tracking_not_found' => self::TRACKING_NUMBER_NOT_FOUND,
        'validation.alpha_num' => self::ALPHA_NUM,
        'validation.receipt_tracking_error' => self::RECEIPT_TRACKING_ERROR,
        'validation.array' => self::ARRAY_INVALID,
        'validation.min_max_integer_min' => self::NUMBER_TOO_SMALL,
        'validation.min_max_integer_max' => self::NUMBER_TOO_BIG,
        'validation.serial_receipt' => self::RECEIPT_SERIAL_ERROR,
        'validation.can_restore_backup' => self::CAN_RESTORE_BACKUP,
        'validation.item_quantity_required' => self::ITEM_QUANTITY_REQUIRED,
        'validation.can_change_payment' => self::CANT_EDIT_PAYMENT,
        'validation.cant_change_void_payment' => self::CANT_CHANGE_VOID_PAYMENT,
        'validation.can_change_payment_bulk' => self::CANT_CHANGE_VOID_PAYMENT_BULK,
        'validation.can_change_payment_status' => self::CANT_CHANGE_VOID_PAYMENT_STATUS,
        'validation.can_export_payment_bulk' => self::PAYMENT_CAN_EXPORT_BULK,
        'validation.item_can_be_deleted' => self::ITEM_CANNOT_BE_DELETED,
        'validation.can_add_inactive_item' => self::INACTIVE_ITEM_CANNOT_BE_ADDED,
        'validation.return_task_status_bulk' => self::INVALID_RETURN_TASK_IDS_STATUS,
        'validation.return_task_change_status' => self::INVALID_RETURN_TASK_IDS_STATUS,
        'validation.user_can_be_deleted' => self::USER_CANNOT_BE_DELETED,
        'validation.void_can_be' => self::VOID_CAN_BE,
        'validation.rma_tn_received' => self::RMA_TN_RECEIVED,
    ];

    public const ALL_VALIDATOR_ERRORS = [
        self::CREDENTIALS_INVALID => MessagesList::WRONG_CREDENTIALS,
        self::EMAIL_NOT_CONFIRMED => MessagesList::EMAIL_NOT_CONFIRMED,
        self::ENTITY_BLOCKED => MessagesList::ENTITY_BLOCKED,
        self::LINK_NOT_AVAILABLE_ANYMORE => MessagesList::LINK_NOT_AVAILABLE_ANYMORE,
        self::PHONE_NOT_CONFIRMED => MessagesList::PHONE_NOT_CONFIRMED,
        self::EMAIL_HAS_BEEN_ALREADY_TAKEN => MessagesList::EMAIL_HAS_BEEN_ALREADY_TAKEN,
        self::ENTITY_IS_WRONG => MessagesList::ENTITY_IS_WRONG,
        self::DATE_WRONG_FORMAT => MessagesList::DATE_REGEX,
        self::CAN_CREATE_BACKUP => MessagesList::CAN_CREATE_BACKUP,
        self::PAYMENT_TYPE_NOT_EXPORTABLE => MessagesList::PAYMENT_TYPE_NOT_EXPORTABLE,
        self::STRING_SIZE => MessagesList::STRING_SIZE,
        self::EXIST_INVALID => MessagesList::EXIST_INVALID,
        self::UNIQUE_INVALID => MessagesList::UNIQUE_INVALID,
    ];

    /**
     * @param int $code
     * @return string
     */
    protected static function getMessage(int $code): string
    {
        return isset(self::ALL_VALIDATOR_ERRORS[$code]) ?
            self::ALL_VALIDATOR_ERRORS[$code] : $code;
    }

    /**
     * @param int $code
     * @param array $params
     * @return array
     */
    public static function createError(int $code,  array $params = [], ?string $field = null): array
    {
        $error = new ErrorMessage(self::getMessage($code), $code);

        return array($error->formatMessageData(null, $params, $field));
    }
    
    /**
     * @param int $code
     * @param array $params
     * @param string|null $field
     * @return string
     */
    public static function createErrorMessage(int $code, array $params = [], ?string $field = null): string
    {
        $placeholders = [];
        foreach ($params as $name => $value) {
            $placeholders['{' . $name . '}'] = $value;
        }
        $value = self::getMessage($code);
        $value = ($placeholders === []) ? $value : strtr($value, $placeholders);

        return $value;
    }
}
