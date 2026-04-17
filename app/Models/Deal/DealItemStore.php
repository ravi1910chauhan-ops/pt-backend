<?php

namespace App\Models\Deal;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DealItemStore extends Model
{
    use HasFactory;

    protected $table = 'deal_item_stores';

    protected $fillable = [
        'deal_item_id', 'deal_id', 'item_id', 'title', 'link', 'created_at', 'updated_at',
    ];

    public function dealItem()
    {
        return $this->belongsTo(DealItem::class, 'deal_item_id', 'id');
    }
}