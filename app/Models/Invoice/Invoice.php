<?php

namespace App\Models\Invoice;

use App\Helpers\ConstantHelper;
use App\Models\Auth\User;
use App\Models\Item\Item;
use App\Models\Serial\SerialHistory;
use App\Models\TrackingNumber\InvoiceTrackingNumber;
use App\Models\Warehouse\Warehouse;
use EloquentFilter\Filterable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasEvents;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

/**
 * Class Invoice
 * @property int $id
 * @property int $warehouse_id
 * @property int $buyer_id
 * @property int $status
 * @property int $created_by
 * @property string $notes
 * @property int $due_date
 * @property int $items_count
 * @property int $items_quantity
 * @property double $total_cost
 * @property int $created_at
 * @property int $updated_at
 * @property int $sync_id
 * @property int $sync_status
 * @property int $sync_last_updated
 * @package App\Models\Invoice
 */
class Invoice extends Model
{
    use HasFactory, Filterable, HasEvents;

    public const STATUS_SALES_ORDER = 1;
    public const STATUS_RESERVED = 2;
    public const STATUS_SHIPPING = 3;
    public const STATUS_COMPLETE = 4;

    public static array $statues = [
        self::STATUS_SALES_ORDER,
        self::STATUS_RESERVED,
        self::STATUS_SHIPPING,
        self::STATUS_COMPLETE
    ];

    protected $dateFormat = 'U';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'warehouse_id',
        'buyer_id',
        'status',
        'created_by',
        'due_date',
        'notes',
        'items_count',
        'items_quantity',
        'total_cost',
        'updated_at',
        'created_at',
        'filter_has_serials',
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
     * @return float
     */
    public function getTotalPrice(): float
    {
        return $this->items->sum(function ($t) {
            return $t->quantity * $t->price;
        });
    }

    /**
     * @return int
     */
    public function getItemsCount(): int
    {
        return $this->items()->count();
    }

    /**
     * @return int
     */
    public function getItemsQuantity(): int
    {
        return $this->items()->sum('quantity');
    }

    /**
     * @return BelongsTo
     */
    public function createdUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * @return BelongsTo
     */
    public function buyer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    /**
     * @return BelongsTo
     */
    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class, 'warehouse_id');
    }

    /**
     * @return HasMany
     */
    public function trackingNumbers(): HasMany
    {
        return $this->hasMany(InvoiceTrackingNumber::class, 'invoice_id');
    }

    /**
     * @return HasMany
     */
    public function serials(): HasMany
    {
        return $this->hasMany(SerialHistory::class, 'invoice_id');
    }

    /**
     * @return HasMany
     */
    public function items(): HasMany
    {
        return $this->hasMany(InvoiceItem::class, 'invoice_id');
    }

    /**
     * @return HasManyThrough
     */
    public function parentItems(): HasManyThrough
    {
        return $this->hasManyThrough(
            Item::class,
            InvoiceItem::class,
            'invoice_id',
            'id',
            'id',
            'item_id'
        );
    }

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
     * @param string|null $search
     * @return Builder
     */
    public function scopeBySearch(Builder $query, ?string $search): Builder
    {
        if (empty($search)) {
            return $query;
        }

        return $query->where('invoices.id', 'like', '%' . $search . '%')
            ->orWhereHas('buyer.profile', function ($q) use ($search) {
                $q->where('uid', 'like', '%' . $search . '%')
                    ->orWhere('email', 'like', '%' . $search . '%')
                    ->orWhere('first_name', 'like', '%' . $search . '%')
                    ->orWhere('last_name', 'like', '%' . $search . '%')
                    ->orWhere(ConstantHelper::getFullNameQuery(), 'like', '%' . $search . '%')
                    ->orWhere('business_name', 'like', '%' . $search . '%')
                    ->orWhere('invoices.sync_id', 'like', '%' . $search . '%');
            })
            ->orWhereHas('trackingNumbers', function ($q) use ($search) {
                $q->where('tracking_number', 'like', '%' . $search . '%');
            })
            ->orWhereHas('items.item', function ($q) use ($search) {
                $q->where('upc', 'like', '%' . $search . '%')
                    ->orWhere('sku', 'like', '%' . $search . '%');
            });
    }

    /**
     * @return bool
     */
    public function canSync(): bool
    {
        return true;
    }

    /**
     * @return string
     */
    public function getStatusName(): string
    {
        return match ($this->status) {
            self::STATUS_SALES_ORDER => 'Sales Order',
            self::STATUS_RESERVED => 'Reserved',
            self::STATUS_SHIPPING => 'Shipping',
            self::STATUS_COMPLETE => 'Complete',
            default => '',
        };
    }

    /**
     * @param Builder $query
     * @return Builder
     */
    public function scopeWithAll(Builder $query): Builder
    {
        return $query->with([
            'buyer',
            'buyer.profile',
            'warehouse',
            'trackingNumbers',
            'createdUser',
            'createdUser.profile',
            'trackingNumbers.courier'
        ]);
    }
}
