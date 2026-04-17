<?php

namespace App\Models\Receipt;

use App\Models\Deal\Deal;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReceiptDeal extends Model                             
{
    use HasFactory;

    protected $table = 'receipt_deals';
    protected $dateFormat = 'U';

    protected $fillable = [
        'receipt_id',
        'deal_id',
        'title',
        'image',
        'cost',
        'commission',
        'total',
    ];

    /**
     * Link to receipt
     */ 
    public function receipt(): BelongsTo
    {
        return $this->belongsTo(Receipt::class, 'receipt_id');
    }

    /**
     * Link to deal
     */
    // public function deal(): BelongsTo
    // {
    //     return $this->belongsTo(Deal::class, 'deal_id');
    // }

    public function deal(): BelongsTo
    {
        return $this->belongsTo(Deal::class, 'deal_id', 'deal_id');
    }

    public function deal_items()
    {
        return $this->hasMany(\App\Models\Deal\DealItem::class, 'deal_id', 'deal_id');
    }

    public function deal_commitment_items()
    {
        return $this->hasMany(\App\Models\Deal\DealCommitmentItem::class, 'commit_deal_id', 'deal_id');
    }

}
                                                                                                                                                                      