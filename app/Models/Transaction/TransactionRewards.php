<?php

namespace App\Models\Transaction;

use App\Models\Auth\User;
use App\Models\Receipt\Receipt;
use App\Models\TrackingNumber\TrackingNumber;
use EloquentFilter\Filterable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class TransactionRewards
 * @property int $id
 * @property int $user_id
 * @property int $receipt_id
 * @property int $tracking_id
 * @property float $amount
 * @property int $created_at
 * @property int $updated_at
 * @package App\Models\TransactionRewards
 */
class TransactionRewards extends Model
{
    use HasFactory, Filterable;

    protected $dateFormat = 'U';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'user_id',
        'receipt_id',
        'tracking_id',
        'amount',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'id',
        'updated_at',
        'created_at',
    ];

    /**
     * @return BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    /**
     * @return BelongsTo
     */
    public function receipt(): BelongsTo
    {
        return $this->belongsTo(Receipt::class, 'receipt_id', 'id');
    }

    /**
     * @return BelongsTo
     */
    public function trackingNumber(): BelongsTo
    {
        return $this->belongsTo(TrackingNumber::class, 'tracking_id', 'id');
    }
}
