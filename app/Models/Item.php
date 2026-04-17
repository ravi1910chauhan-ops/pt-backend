<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;

    // If your table name is not 'items', uncomment the following line:
    // protected $table = 'items';

    // If you're using guarded fields (e.g., no mass assignment):
    protected $guarded = [];

    // OR, if you prefer fillable fields, use this instead:
    // protected $fillable = ['name', 'description', 'price', ...];

    /**
     * Deals that belong to the item.
     */
    public function deals()
    {
        return $this->belongsToMany(Deal::class, 'deal_items')
            ->using(\App\Models\Deal\DealItem::class)
            ->withPivot('upc', 'title', 'model')
            ->withTimestamps();
    }
}