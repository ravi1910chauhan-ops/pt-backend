<?php

namespace App\Models\Deal;

use Illuminate\Database\Eloquent\Model;

class DealCommitmentItem extends Model
{
    protected $fillable = [
        'commitment_id',
        'deal_item_id',
        'commit_deal_id',
        'commit_qty',
        'user_id',
        'receive_qty',
    ];

    public $timestamps = false;

    public function commitment()
    {
        return $this->belongsTo(DealCommitment::class);
    }

    public function dealItem()
    {
        return $this->belongsTo(DealItem::class);
    }
}
