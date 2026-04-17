<?php

namespace App\Models\Deal;

use Illuminate\Database\Eloquent\Model;

class DealItem extends Model
{
    protected $table = 'deal_items';
    protected $primaryKey = 'id';
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = true;

    protected $fillable = [
        'deal_id', 'item_id', 'sku', 'title', 'cost', 'inventory', 'total_cost',
        'can_be_deleted', 'double_verify', 'serial_required', 'sellercloud_serial_required',
        'images', 'upc', 'upc_link', 'model', 'part_number', 'brand', 'asin',
        'required_serial_length', 'description', 'color', 'dimension', 'weight',
        'price', 'calculatedCost', 'calculated_cost_at', 'commission', 'box_quantity',
        'box_weight', 'status', 'sync', 'receive_by_date', 'capacity', 'max_quantity',
        'is_selected','stores'
    ];

    protected $casts = [
        'cost' => 'decimal:2',
        'price' => 'integer',
        'inventory' => 'integer',
        'total_cost' => 'decimal:2', // Updated to match schema (decimal(10,2))
        'can_be_deleted' => 'boolean',
        'double_verify' => 'boolean',
        'serial_required' => 'boolean',
        'sellercloud_serial_required' => 'boolean',
        'required_serial_length' => 'integer',
        'weight' => 'integer',
        'calculatedCost' => 'decimal:2',
        'commission' => 'decimal:2',
        'box_quantity' => 'integer',
        'box_weight' => 'integer',
        'status' => 'integer',
        'sync' => 'boolean',
        'is_selected' => 'boolean',
        'stores' => 'array',
        'images' => 'array',
    ];

    public function stores()
    {
        return $this->hasMany(DealItemStore::class, 'deal_item_id', 'id');
    }

    public function deal()
    {
        return $this->belongsTo(Deal::class, 'deal_id', 'deal_id');
        // ⚠️ Note: use ('deal_id', 'deal_id') because deals table’s PK is `deal_id` (string), not `id`
    }

    public function item()
    {
        return $this->belongsTo(\App\Models\Item::class, 'item_id', 'id');
    }

    // DealItem.php
    public function commitmentItems()
    {
        return $this->hasMany(\App\Models\Deal\DealCommitmentItem::class, 'deal_item_id', 'id');
    }
}


// namespace App\Models\Deal;

// use Illuminate\Database\Eloquent\Model;

// class DealItem extends Model
// {
//     protected $table = 'deal_items';
//     protected $primaryKey = 'id';
//     public $incrementing = true;
//     protected $keyType = 'int';
//     public $timestamps = true;

//     protected $fillable = [
//         'deal_id', 'item_id', 'sku', 'title', 'cost', 'inventory', 'total_cost',
//         'can_be_deleted', 'double_verify', 'serial_required', 'sellercloud_serial_required',
//         'images', 'upc', 'upc_link', 'model', 'part_number', 'brand', 'asin',
//         'required_serial_length', 'description', 'color', 'dimension', 'weight',
//         'price', 'calculated_cost', 'calculated_cost_at', 'commission', 'box_quantity',
//         'box_weight', 'status', 'sync', 'receive_by_date', 'capacity', 'max_quantity',
//         'is_selected','stores'
//     ];

//     protected $casts = [
//         'cost' => 'integer',
//         'price' => 'integer',
//         'inventory' => 'integer',
//         'total_cost' => 'decimal:2', // Updated to match schema (decimal(10,2))
//         'can_be_deleted' => 'boolean',
//         'double_verify' => 'boolean',
//         'serial_required' => 'boolean',
//         'sellercloud_serial_required' => 'boolean',
//         'required_serial_length' => 'integer',
//         'weight' => 'integer',
//         'calculated_cost' => 'integer',
//         'commission' => 'integer',
//         'box_quantity' => 'integer',
//         'box_weight' => 'integer',
//         'status' => 'integer',
//         'sync' => 'boolean',
//         'is_selected' => 'boolean',
//         'stores' => 'array',
//         'images' => 'array',
//     ];

//     public function stores()
//     {
//         return $this->hasMany(DealItemStore::class, 'deal_item_id', 'id');
//     }

//     public function deal()
//     {
//         return $this->belongsTo(Deal::class, 'deal_id', 'deal_id');
//         // ⚠️ Note: use ('deal_id', 'deal_id') because deals table’s PK is `deal_id` (string), not `id`
//     }

//     public function item()
//     {
//         return $this->belongsTo(\App\Models\Item::class, 'item_id', 'id');
//     }

//     // DealItem.php
//     public function commitmentItems()
//     {
//         return $this->hasMany(\App\Models\Deal\DealCommitmentItem::class, 'deal_item_id', 'id');
//     }
// }
