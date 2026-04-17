<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $table = 'items';
    protected $primaryKey = 'id';
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = true;

    protected $fillable = [
        'sku', 'title', 'cost', 'upc', 'image_link', 'double_verify', 'serial_required',
        'sellercloud_serial_required', 'upc_url', 'exists_on_upc_db', 'model', 'part_number',
        'brand', 'asin', 'required_serial_length', 'description', 'color', 'dimension',
        'weight', 'price', 'commission', 'box_quantity', 'box_weight', 'box_type_id',
        'status', 'created_in_receipt', 'sync', 'sync_id', 'sync_status', 'sync_images_status',
        'inventory', 'total_cost', 'can_be_deleted', 'calculated_cost', 'calculated_cost_at',
        'receive_by_date', 'capacity', 'maxQuantity', 'created_at', 'updated_at'
    ];

    protected $casts = [
        'cost' => 'decimal:2',
        'price' => 'integer',
        'inventory' => 'integer',
        'total_cost' => 'decimal:2',
        'calculated_cost' => 'decimal:2',
        'commission' => 'decimal:2',
        'box_quantity' => 'integer',
        'box_weight' => 'double',
        'weight' => 'double',
        'double_verify' => 'boolean',
        'serial_required' => 'boolean',
        'sellercloud_serial_required' => 'boolean',
        'exists_on_upc_db' => 'boolean',
        'created_in_receipt' => 'boolean',
        'sync' => 'boolean',
        'status' => 'integer',
        'sync_status' => 'integer',
        'sync_images_status' => 'integer',
        'can_be_deleted' => 'boolean',
    ];
}