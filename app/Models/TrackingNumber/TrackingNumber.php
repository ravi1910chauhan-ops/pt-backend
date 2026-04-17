<?php

namespace App\Models\TrackingNumber;

use App\Helpers\ConstantHelper;
use App\Models\Auth\User;
use App\Models\Courier\Courier;
use App\Models\Receipt\Receipt;
use App\Models\Transaction\TransactionRewards;
use EloquentFilter\Filterable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Class TrackingNumber
 * @property int $id
 * @property int $receipt_id
 * @property string $tracking_number
 * @property boolean $received
 * @property boolean $verified
 * @property boolean $errors
 * @property boolean $reward
 * @property boolean $rejected
 * @property string $notes
 * @property int $otp
 * @property int $created_by
 * @property int $buyer_id
 * @property boolean $created_by_buyer
 * @property int $verified_in_service
 * @property int $shipping_date
 * @property int $received_date
 * @property int $delivered_date
 * @property int $created_from_receipt
 * @property int $created_at
 * @property int $updated_at
 * @method static Builder|self byOrder(string $defaultOrder, string $value, ?string $fieldName)
 * @method static Builder|self byCreated(bool $showAll)
 * @method static Builder|self byIdsAndReceived(array $ids, bool $received)
 * @method static Builder|self byIds(array $ids)
 * @method static Builder|self byTrackingNumbersAndReceived(array $numbers, bool $received)
 * @method static Builder|self byTrackingNumbersAndReceivedBuyer(array $numbers, int $buyerId, bool $received)
 * @package App\Models\TrackingNumber
 */
class TrackingNumber extends Model
{
    use HasFactory, Filterable;

    public const IS_REJECTED = 1;
    public const IS_NOT_REJECTED = 0;

    protected $dateFormat = 'U';

    protected $casts = [
        'potential_couriers' => 'array'
    ];

    protected $dates = [
        'created_at',
        'updated_at',
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'courier_id',
        'receipt_id',
        'tracking_number',
        'received',
        'verified',
        'errors',
        'reward',
        'rejected',
        'notes',
        'otp',
        'created_by',
        'buyer_id',
        'created_by_buyer',
        'order_number',
        'order_amount',
        'verified_in_service',
        'potential_couriers',
        'shipping_date',
        'received_date',
        'delivered_date',
        'created_from_receipt',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'updated_at',
        'created_at',
    ];

    /**
     * @param Builder $query
     * @param string $defaultOrder
     * @param string|null $value
     * @param string|null $fieldName
     * @return Builder
     */
    public function scopeByOrder(Builder $query, string $defaultOrder, ?string $value, ?string $fieldName): Builder
    {
        return $fieldName && $value ? $query->orderBy($fieldName, $value) :
            $query->orderBy($defaultOrder, 'DESC');
    }

    /**
     * @param Builder $query
     * @param bool $showAll
     * @return Builder
     */
    public function scopeByCreated(Builder $query, bool $showAll): Builder
    {
        if (!$showAll) {
            return $query->where('created_from_receipt', 0)->orWhere('created_from_receipt', null);
        }
        return $query;
    }

    /**
     * @param Builder $query
     * @param string|null $search
     * @return Builder
     */
    public function scopeBySearch(Builder $query, ?string $search): Builder
    {
        if (empty($search)) {
            return $query;
        }

        return $query->where('tracking_number', 'like', '%' . $search . '%')
            ->orWhereHas('buyer.profile', function ($q) use ($search) {
                $q->where('uid', 'like', '%' . $search . '%')
                    ->orWhere('email', 'like', '%' . $search . '%')
                    ->orWhere('first_name', 'like', '%' . $search . '%')
                    ->orWhere('last_name', 'like', '%' . $search . '%')
                    ->orWhere(ConstantHelper::getFullNameQuery(), 'like', '%' . $search . '%')
                    ->orWhere('business_name', 'like', '%' . $search . '%');
            });
    }

    /**
     * @param Builder $query
     * @param array $ids
     * @param bool $received
     * @return Builder
     */
    public function scopeByIdsAndReceived(Builder $query, array $ids, bool $received): Builder
    {
        return $query->whereIn('id', $ids)->where('received', $received);
    }

    /**
     * @param Builder $query
     * @param array $ids
     * @return Builder
     */
    public function scopeByIds(Builder $query, array $ids): Builder
    {
        return $query->whereIn('id', $ids);
    }

    /**
     * @param Builder $query
     * @param array $numbers
     * @param bool $received
     * @return Builder
     */
    public function scopeByTrackingNumbersAndReceived(Builder $query, array $numbers, bool $received): Builder
    {
        return $query->whereIn('tracking_number', $numbers)->where('received', $received);
    }

    /**
     * @param Builder $query
     * @param array $numbers
     * @param int $buyerId
     * @param bool $received
     * @return Builder
     */
    public function scopeByTrackingNumbersAndReceivedBuyer(
        Builder $query,
        array $numbers,
        int $buyerId,
        bool $received
    ): Builder {
        return $query->whereIn('tracking_number', $numbers)
            ->where('received', $received)
            ->where('tracking_numbers.created_by', $buyerId)
            ->whereNull('tracking_numbers.receipt_id');
    }

    /**
     * @return BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    /**
     * @return BelongsTo
     */
    public function buyer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'buyer_id', 'id');
    }

    /**
     * @return BelongsTo
     */
    public function courier(): BelongsTo
    {
        return $this->belongsTo(Courier::class, 'courier_id', 'id');
    }

    /**
     * @return BelongsTo
     */
    public function receipt(): BelongsTo
    {
        return $this->belongsTo(Receipt::class, 'receipt_id', 'id');
    }

    /**
     * @return HasMany
     */
    public function transactionReward(): HasMany
    {
        return $this->hasMany(TransactionRewards::class, 'tracking_id', 'id');
    }

    /**
     * @param Builder $query
     * @return Builder
     */
    public function scopeWithAll(Builder $query): Builder
    {
        return $query->with([
            'receipt',
            'receipt.items',
            'courier',
            'user',
            'user.profile',
            'buyer',
            'buyer.profile',
            'transactionReward',
        ]);
    }

    /**
     * Checks error flag of tracking number.
     * Tracking number is considered to have error if its buyer is not the same as receipt buyer
     */
    public function checkHasErrors(): bool
    {
        return $this->buyer_id && $this->receipt_id && $this->buyer_id != $this->receipt->buyer_id;
    }
}
