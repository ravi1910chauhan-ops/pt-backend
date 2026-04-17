<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateNewSearchViewFixSoftDelete extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement('DROP VIEW IF EXISTS search_views;');
        DB::statement("CREATE VIEW search_views AS
        SELECT users.id as id, uid as uid, p.first_name as first_name, p.last_name as last_name, p.business_name as business_name,
        email as email, null as sku, null as upc, null as tracking_number, null as buyer_id, null as created_by_buyer, users.created_at as created, 'user' as entity
        from users
        JOIN user_profiles p ON p.user_id = users.id
        UNION
        SELECT receipts.id AS id, null as uid, null as first_name, null as last_name, null as business_name, null AS email, null as sku,
        null as upc, t.tracking_number as tracking_number, receipts.buyer_id as buyer_id, null as created_by_buyer, receipts.created_at as created, 'receipt' as entity
        from receipts
        LEFT JOIN tracking_numbers t ON t.receipt_id = receipts.id
        UNION
        SELECT id AS id, null as uid, null as first_name, null as last_name, null as business_name, null AS email, sku as sku,
        upc as upc, null as tracking_number, null as buyer_id, null as created_by_buyer, created_at as created, 'item' as entity
        from items
        UNION
        SELECT id as id, null as uid, null as first_name, null as last_name, null as business_name, null as email,
        null as sku, null as upc, tracking_number as tracking_number, created_by as buyer_id, created_by_buyer as created_by_buyer, created_at as created, 'trackingNumber' as entity
        from tracking_numbers
        WHERE tracking_numbers.created_by_buyer = 1 AND tracking_numbers.deleted_at = null
        UNION
        SELECT invoices.id as id, null as uid, null as first_name, null as last_name, null as business_name, null as email,
        null as sku, null as upc, it.tracking_number as tracking_number, null as buyer_id, null as created_by_buyer, invoices.created_at as created, 'invoice' as entity
        from invoices
        LEFT JOIN invoice_tracking_numbers it ON it.invoice_id = invoices.id;"
        );
    }

    public function down()
    {
        DB::statement("DROP VIEW IF EXISTS search_views");
    }
}
