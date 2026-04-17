<?php

namespace App\Models\Deal;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Deal extends Model
{
    use HasFactory;

    protected $table = 'deals';

    protected $fillable = [
        'deal_id', 'title', 'upc', 'model', 'cost', 'commission', 'total',
        'in_store', 'active', 'on_sale', 'location', 'image', 'instruction_message',
        'start_date', 'end_date', 'capacity', 'maxQuantity', 'sort_order',
    ];

    protected $casts = [
        'cost' => 'decimal:2',
        'commission' => 'decimal:2',
        'total' => 'decimal:2',
        'in_store' => 'boolean',
        'active' => 'boolean',
        'on_sale' => 'boolean',
        'location' => 'array',
    ];

    // ✅ Add this method here
    public static function filter(array $filters)
    {
        $query = self::query();

        if (!empty($filters['search'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('deal_id', 'like', '%' . $filters['search'] . '%')
                    ->orWhere('title', 'like', '%' . $filters['search'] . '%')
                    ->orWhere('upc', 'like', '%' . $filters['search'] . '%')
                    ->orWhere('model', 'like', '%' . $filters['search'] . '%');
            });
        }

        if (isset($filters['status'])) {
            $query->where('active', $filters['status']);
        }

        if (!empty($filters['location'])) {
            $query->whereJsonContains('location', $filters['location']);
        }

        if (!empty($filters['startDate'])) {
            $query->whereDate('start_date', '>=', $filters['startDate']);
        }

        if (!empty($filters['endDate'])) {
            $query->whereDate('end_date', '<=', $filters['endDate']);
        }

        return $query;
    }

    public function notes()
    {
        return $this->hasMany(DealNote::class, 'deal_id', 'deal_id');
    }

    public function flags()
    {
        return $this->hasMany(DealFlag::class, 'deal_id', 'deal_id');
    }

    public function dealItems()
    {
        return $this->hasMany(DealItem::class, 'deal_id', 'deal_id');
    }
}

// class Deal extends Model
// {
//     use HasFactory;

//     protected $table = 'deals';

//     protected $fillable = [
//         'deal_id', 'title', 'upc', 'model', 'cost', 'commission', 'total',
//         'in_store', 'active', 'on_sale', 'location', 'image', 'instruction_message',
//         'start_date', 'end_date', 'capacity', 'maxQuantity'
//     ];

//     protected $casts = [
//         'cost' => 'decimal:2',
//         'commission' => 'decimal:2',
//         'total' => 'decimal:2',
//         'in_store' => 'boolean',
//         'active' => 'boolean',
//         'on_sale' => 'boolean',
//         'location' => 'array',
//     ];

//     public function notes()
//     {
//         return $this->hasMany(DealNote::class, 'deal_id', 'deal_id');
//     }

//     public function flags()
//     {
//         return $this->hasMany(DealFlag::class, 'deal_id', 'deal_id');
//     }

//     public function dealItems()
//     {
//         return $this->hasMany(DealItem::class, 'deal_id', 'deal_id');
//     }
// }