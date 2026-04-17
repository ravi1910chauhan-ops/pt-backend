<?php

namespace App\Helpers;

class ConstantRoleHelper
{
    public const ROUTE_USER_VIEW = 1;
    public const ROUTE_USER_UPDATE = 2;
    public const ROUTE_USER_LIST = 3;
    public const ROUTE_USER_CREATE = 4;
    public const ROUTE_USER_ENABLE = 14;
    public const ROUTE_USER_EXPORT = 100;

    public const ROUTE_EMAIL_UPDATE = 5;

    public const ROUTE_PASSWORD_UPDATE = 6;
    public const ROUTE_USER_PASSWORD_CHANGE = 150;

    public const ROUTE_CURRENT_VIEW = 7;
    public const ROUTE_CURRENT_UPDATE = 8;

    public const ROUTE_WAREHOUSE_LIST = 9;
    public const ROUTE_WAREHOUSE_CREATE = 10;
    public const ROUTE_WAREHOUSE_DELETE = 11;
    public const ROUTE_WAREHOUSE_VIEW = 12;
    public const ROUTE_WAREHOUSE_INVENTORY = 86;
    public const ROUTE_WAREHOUSE_INVENTORY_EXPORT = 87;
    public const ROUTE_WAREHOUSE_UPDATE = 13;
    public const ROUTE_WAREHOUSE_ENABLE = 15;

    public const ROUTE_ITEM_UPC_CHECK = 16;
    public const ROUTE_ITEM_CREATE = 17;
    public const ROUTE_ITEM_VIEW = 18;
    public const ROUTE_ITEM_ENABLE = 19;
    public const ROUTE_ITEM_DELETE = 20;
    public const ROUTE_ITEM_LIST = 21;
    public const ROUTE_ITEM_UPDATE = 22;
    public const ROUTE_ITEM_EXPORT = 91;
    public const ROUTE_ITEM_INVENTORY = 95;

    public const ROUTE_ITEM_RECALCULATE = 702;

    public const ROUTE_INVENTORY_ADJUSTMENT_LIST = 23;
    public const ROUTE_INVENTORY_ADJUSTMENT_TOTAL = 24;
    public const ROUTE_INVENTORY_ADJUSTMENT_DELETE = 25;
    public const ROUTE_INVENTORY_ADJUSTMENT_UPDATE = 26;
    public const ROUTE_INVENTORY_ADJUSTMENT_CREATE = 27;
    public const ROUTE_INVENTORY_ADJUSTMENT_EXPORT = 701;

    public const ROUTE_TRACKING_NUMBER_LIST = 28;
    public const ROUTE_TRACKING_NUMBER_VIEW = 29;
    public const ROUTE_TRACKING_NUMBER_LIST_OWN = 30;
    public const ROUTE_TRACKING_NUMBER_VIEW_OWN = 31;
    public const ROUTE_TRACKING_NUMBER_TOTAL = 32;
    public const ROUTE_TRACKING_NUMBER_TOTAL_OWN = 33;
    public const ROUTE_TRACKING_NUMBER_REJECT = 34;
    public const ROUTE_TRACKING_NUMBER_DELETE = 35;
    public const ROUTE_TRACKING_NUMBER_DELETE_OWN = 36;
    public const ROUTE_TRACKING_NUMBER_CREATE = 37;
    public const ROUTE_TRACKING_NUMBER_UPDATE = 38;
    public const ROUTE_TRACKING_NUMBER_PACKAGE_ITEMS = 39;
    public const ROUTE_TRACKING_NUMBER_EXPORT = 310;
    public const ROUTE_TRACKING_NUMBER_EXPORT_OWN = 311;

    public const ROUTE_SERIAL_CREATE = 40;
    public const ROUTE_SERIAL_UPDATE = 41;
    public const ROUTE_SERIAL_DELETE = 42;
    public const ROUTE_SERIAL_LIST = 43;
    public const ROUTE_SERIAL_EXPORT = 601;

    public const ROUTE_RECEIPT_CREATE = 44;
    public const ROUTE_RECEIPT_SEARCH_TRACKING = 45;
    public const ROUTE_RECEIPT_ITEM_CREATE = 46;
    public const ROUTE_RECEIPT_UPDATE = 47;

    public const ROUTE_RECEIVING_CREATE = 48;
    public const ROUTE_RECEIVING_LIST = 49;
    public const ROUTE_RECEIVING_VIEW = 50;
    public const ROUTE_RECEIVING_LIST_OWN = 51;
    public const ROUTE_RECEIVING_VIEW_OWN = 52;
    public const ROUTE_RECEIVING_SWITCH = 53;
    public const ROUTE_RECEIVING_DELETE = 54;
    public const ROUTE_RECEIVING_UPDATE = 55;
    public const ROUTE_RECEIVING_PACKAGE_ITEMS = 56;
    public const ROUTE_RECEIVING_PACKAGE_ITEMS_OWN = 57;
    public const ROUTE_RECEIVING_EXPORT = 92;
    public const ROUTE_RECEIVING_EXPORT_OWN = 104;
    public const ROUTE_RECEIVING_PDF = 102;

    public const ROUTE_PAYMENT_VIEW = 58;
    public const ROUTE_PAYMENT_VIEW_OWN = 59;
    public const ROUTE_PAYMENT_LIST = 60;
    public const ROUTE_PAYMENT_LIST_OWN = 61;
    public const ROUTE_PAYMENT_LIST_TOTAL = 62;
    public const ROUTE_PAYMENT_LIST_TOTAL_OWN = 63;
    public const ROUTE_PAYMENT_DELETE = 64;
    public const ROUTE_PAYMENT_CREATE = 65;
    public const ROUTE_PAYMENT_UPDATE = 66;
    public const ROUTE_PAYMENT_BALANCE = 67;
    public const ROUTE_PAYMENT_BALANCE_OWN = 112;
    public const ROUTE_PAYMENT_CHANGE = 68;
    public const ROUTE_PAYMENT_CHANGE_ORDER = 69;
    public const ROUTE_PAYMENT_CHANGE_ORDER_ALL = 70;
    public const ROUTE_PAYMENT_CHANGE_BULK = 71;
    public const ROUTE_PAYMENT_EXPORT = 93;
    public const ROUTE_PAYMENT_EXPORT_OWN = 103;
    public const ROUTE_PAYMENT_EXPORT_PDF = 97;
    public const ROUTE_PAYMENT_EXPORT_PDF_BULK = 101;

    public const ROUTE_INVOICE_LIST = 72;
    public const ROUTE_INVOICE_VIEW = 73;
    public const ROUTE_INVOICE_DELETE = 74;
    public const ROUTE_INVOICE_TRACKING_DELETE = 75;
    public const ROUTE_INVOICE_CREATE = 89;
    public const ROUTE_INVOICE_UPDATE = 90;
    public const ROUTE_INVOICE_EXPORT = 94;
    public const ROUTE_INVOICE_EXPORT_PDF = 96;
    public const ROUTE_INVOICE_PACKAGE_ITEMS = 220;

    public const ROUTE_BACKUP_CREATE = 76;
    public const ROUTE_BACKUP_VIEW = 77;
    public const ROUTE_BACKUP_DELETE = 78;
    public const ROUTE_BACKUP_LIST = 98;
    public const ROUTE_BACKUP_RESTORE = 99;

    public const ROUTE_CREDIT_CHARGE_VIEW = 79;
    public const ROUTE_CREDIT_CHARGE_DELETE = 80;
    public const ROUTE_CREDIT_CHARGE_UPDATE = 81;
    public const ROUTE_CREDIT_CHARGE_CREATE = 82;
    public const ROUTE_CREDIT_CHARGE_TOTAL = 83;
    public const ROUTE_CREDIT_CHARGE_LIST = 84;
    public const ROUTE_CREDIT_CHARGE_LIST_OWN = 85;
    public const ROUTE_CREDIT_CHARGE_EXPORT = 501;
    public const ROUTE_CREDIT_CHARGE_EXPORT_OWN = 502;

    public const ROUTE_GENERAL_SEARCH = 88;

    public const ROUTE_TICKET_CREATE = 105;
    public const ROUTE_TICKET_LIST = 106;
    public const ROUTE_TICKET_VIEW = 107;
    public const ROUTE_TICKET_DELETE = 108;
    public const ROUTE_TICKET_TYPE_CREATE = 109;
    public const ROUTE_TICKET_TYPE_LIST = 110;
    public const ROUTE_TICKET_TYPE_DELETE = 111;
    public const ROUTE_TICKET_FILES_LIST = 140;
    public const ROUTE_TICKET_FILES_LIST_OWN = 141;
    public const ROUTE_TICKET_CHANGE_STATUS = 142;
    public const ROUTE_TICKET_EXPORT = 143;
    public const ROUTE_TICKET_CHANGE = 144;
    public const ROUTE_TICKET_UPDATE = 145;
    public const ROUTE_TICKET_TYPE_UPDATE = 400;

    public const ROUTE_TICKET_HISTORY_LIST = 146;
    public const ROUTE_TICKET_HISTORY_CREATE = 147;
    public const ROUTE_TICKET_HISTORY_UPDATE = 148;
    public const ROUTE_TICKET_HISTORY_DELETE = 149;

    public const ROUTE_FILE_CREATE = 120;
    public const ROUTE_FILE_VIEW = 121;
    public const ROUTE_FILE_VIEW_OWN = 122;
    public const ROUTE_FILE_DELETE = 123;
    public const ROUTE_FILE_DELETE_OWN = 124;

    public const ROUTE_SAVED_REPLY_CREATE = 151;
    public const ROUTE_SAVED_REPLY_UPDATE = 152;
    public const ROUTE_SAVED_REPLY_LIST = 153;
    public const ROUTE_SAVED_REPLY_DELETE = 154;
    public const ROUTE_SAVED_REPLY_BULK = 155;

    public const ROUTE_RETURN_TASK_CREATE = 156;
    public const ROUTE_RETURN_TASK_UPDATE = 157;
    public const ROUTE_RETURN_TASK_LIST = 158;
    public const ROUTE_RETURN_TASK_DELETE = 159;
    public const ROUTE_RETURN_TASK_VIEW = 160;
    public const ROUTE_RETURN_TASK_EXPORT = 161;
    public const ROUTE_RETURN_TASK_BULK = 162;
    public const ROUTE_RETURN_TASK_SERIAL_CREATE = 165;
    public const ROUTE_RETURN_TASK_CHANGE = 166;
    public const ROUTE_RETURN_TASK_TICKET = 167;
    public const ROUTE_RETURN_TASK_UPDATE_OWN = 168;
    public const ROUTE_RETURN_TASK_DELETE_OWN = 169;

    public const ROUTE_RMA_CREATE = 163;
    public const ROUTE_RMA_DELETE = 164;

    public const ROUTE_DELETE_USER_PROFILE = 301;

    public const ROUTE_INVOICE_LIST_TOTAL = 320;
    public const ROUTE_INVOICE_LIST_TOTAL_OWN = 321;
    public const ROUTE_RECEIVING_LIST_TOTAL = 340;
    public const ROUTE_RECEIVING_LIST_TOTAL_OWN = 341;
    
    public const ROUTE_SELLERCLOUD_LOG = 351;

    public const ROUTE_IMAGE_CREATE = 708;

    public const VIEW_TRACKING_NUMBER = 'viewTrackingNumber';
    public const LIST_TRACKING_NUMBER_OWN = 'listTrackingNumberOwn';
    public const VIEW_TRACKING_NUMBER_OWN = 'viewTrackingNumberOwn';
    public const DELETE_TRACKING_NUMBER = 'deleteTrackingNumber';
    public const DELETE_TRACKING_NUMBER_OWN = 'deleteTrackingNumberOwn';
    public const TOTAL_TRACKING_NUMBER_OWN = 'totalTrackingNumberOwn';
    public const LIST_RECEIVING_OWN = 'listReceivingOwn';
    public const VIEW_RECEIVING_OWN = 'viewReceivingOwn';
    public const VIEW_RECEIVING_PACKAGE = 'packageReceiving';
    public const VIEW_RECEIVING_PACKAGE_OWN = 'packageReceivingOwn';
    public const DELETE_RECEIVING = 'deleteReceiving';
    public const CREATE_PAYMENT = 'createPayment';
    public const VIEW_PAYMENT = 'viewPayment';
    public const BALANCE_PAYMENT = 'balancePayment';
    public const LIST_PAYMENT_OWN= 'listPaymentOwn';
    public const TOTAL_PAYMENT_OWN = 'totalPaymentOwn';
    public const VIEW_PAYMENT_OWN = 'viewPaymentOwn';
    public const LIST_CREDIT_CHARGE_OWN = 'listCreditChargeOwn';
    public const TOTAL_RECEIVING_OWN = 'totalReceivingOwn';
}
