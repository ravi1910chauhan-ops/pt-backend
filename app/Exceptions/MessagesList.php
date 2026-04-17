<?php

namespace App\Exceptions;

/**
 * Class MessagesList
 * @package rest\components\validation
 * @codingStandardsIgnoreFile Generic.Files.LineLength.MaxExceeded
 */
class MessagesList
{

    public const USER_DOES_NOT_EXIST = 'User does not exist';
    public const EMAIL_IS_INVALID = 'Email is invalid.';
    public const PASSWORD_MISSMATCH = 'Password missmatch';
    public const EMAIL_NOT_CONFIRMED = 'Email is not confirmed';
    public const WRONG_PHONE_NUMBER = 'Wrong phone number';
    public const WRONG_VERIFICATION_CODE = 'Wrong verification code';
    public const WRONG_CREDENTIALS = 'Incorrect email address and/or password';
    public const ENTITY_BLOCKED = '{entity} is blocked';
    public const PASSWORD_NOT_EQUAL = 'Password must be equal to Confirm password.';
    public const CONFIRM_PASSWORD_NOT_EQUAL = 'Confirm password must be equal to Password.';
    public const INCORRECT_CODE = 'Incorrect code. Please try again.';
    public const LINK_NOT_AVAILABLE_ANYMORE = 'Link is not available anymore.';
    public const PHONE_NOT_CONFIRMED = 'Phone is not confirmed';
    public const EMAIL_HAS_BEEN_ALREADY_TAKEN = 'Email has been already taken';
    public const EMAIL_HAS_BEEN_ALREADY_VERIFIED = 'This email already verified';
    public const TOKEN_NOT_FOUND = 'Token not found';
    public const ENTITY_IS_WRONG = '{entity} is invalid.';
    public const DATE_REGEX = 'The date of birth format must be m/d/Y.';
    public const NOT_FOUND = 'Not found.';
    public const FORBIDDEN = 'Forbidden.';
    public const UPCITEMDB_NOT_FOUND = 'The current UPC code was not found.';
    public const SERIAL_CODE_INVALID = 'Serial code must contain only "-" symbol, latin alphabet letters [a-z] and/or numbers [0-9].';
    public const TRACKING_NUMBER_NOT_FOUND = 'The tracking number was not found.';
    public const SEARCH_TRACKING_NUMBER_NOT_FOUND = 'Sorry, there are no search results. Please try a different search.';
    public const CAN_CREATE_BACKUP = 'There is already a backup for today. Please try again next day.';
    public const PAYMENT_TYPE_NOT_EXPORTABLE = 'The payment with wire or quick pay type cannot be exported.';
    public const SKU_REGEX = 'The SKU can only have symbols: a-zA-Z1234567890~!@#$%^&()_-+=~` /*>.';
    public const UNVERIFIED_PHONE_RATE_LIMIT = 'You cannot send more than 3 codes to an unverified phone number. Please verify your login by email and verify your phone number in your profile.';
    public const UNIQUE_VALUE = 'Upc has already been taken. Entered: {value}';
    public const STRING_SIZE = 'The {attribute} must be {size} characters. Entered: {value}';
    public const EXIST_INVALID = 'Scanned value is an existing UPC. Please scan a serial number. Entered: {value}';
    public const UNIQUE_INVALID = '{attribute} has already been taken. Entered: {value}';
}
