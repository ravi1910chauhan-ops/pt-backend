<?php

namespace App\Models\Receipt;

use App\Helpers\ConstantHelper;
use App\Models\Auth\User;
use App\Models\Item\Item;
use App\Models\Payment\Payment;
use App\Models\ReturnTask\ReturnTask;
use App\Models\Serial\SerialHistory;
use App\Models\TrackingNumber\TrackingNumber;
use App\Models\Transaction\TransactionRewards;
use App\Models\Warehouse\Warehouse;
use EloquentFilter\Filterable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\DB;

/**
 * Class Receipt
 * @property int $id
 * @property int $delivery_method
 * @property int $warehouse_id
 * @property int $buyer_id
 * @property bool $no_buyer
 * @property bool $no_tracking
 * @property bool $no_items
 * @property bool $is_finished
 * @property int $receipt_type
 * @property int $status
 * @property boolean $manual_status
 * @property int $created_by
 * @property int $items_count
 * @property int $items_received_qty
 * @property int $items_expected_qty
 * @property double $total_cost
 * @property string $notes
 * @property int $sync_status
 * @property string $sync_id
 * @property int $created_at
 * @property int $updated_at
 *
 * @property User $buyer
 * @package App\Models\Receipt
 */
class Receipt extends Model
{
    use HasFactory, Filterable;

    public const DELIVERY_DROP_OFF = 1;
    public const DELIVERY_SHIP_DIRECT = 2;

    public const STATUS_VERIFIED = 1;
    public const STATUS_UNVERIFIED = 2;

    public const RECEIPT_TYPE_ORDER = 1; //Purchase order
    public const RECEIPT_TYPE_RECEIVING = 2; //Receiving (default)

    //Partially Received (virtual type flag and non-stored in type field). Only used in filter
    public const RECEIPT_FILTER_PARTIALLY_RECEIVED = 3;

    public static array $deliveryMethods = [self::DELIVERY_DROP_OFF, self::DELIVERY_SHIP_DIRECT];

    public static array $receiptTypes = [self::RECEIPT_TYPE_ORDER, self::RECEIPT_TYPE_RECEIVING];

    public static array $receiptStatuses = [self::STATUS_VERIFIED, self::STATUS_UNVERIFIED];

    protected $dateFormat = 'U';


    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'delivery_method',
        'warehouse_id',
        'buyer_id',
        'no_buyer',
        'no_tracking',
        'no_items',
        'is_finished',
        'status',
        'manual_status',
        'created_by',
        'items_count',
        'items_received_qty',
        'total_cost',
        'notes',
        'void',
        'active',
        'receipt_type',
        'wpo',
        'filter_has_serials',
        'sync_status',
        'sync_id',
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
        if ($this->receipt_type != self::RECEIPT_TYPE_RECEIVING) {
            return 0.00;
        }
        $total = $this->items()
            ->sum(DB::raw('received_qty * (cost + commission)'));
        return round($total, 2);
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
    public function getReceivedItemsQuantity(): int
    {
        if ($this->receipt_type != self::RECEIPT_TYPE_RECEIVING) {
            return 0.00;
        }
        return $this->items()->sum(DB::raw('received_qty'));
    }

    /**
     * @return int
     */
    public function getExpectedItemsQuantity(): int
    {
        return $this->items()->sum(DB::raw('expected_qty'));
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
        return $this->hasMany(TrackingNumber::class, 'receipt_id');
    }

    /**
     * @return HasMany
     */
    public function serials(): HasMany
    {
        return $this->hasMany(SerialHistory::class, 'receipt_id');
    }

    /**
     * @return HasMany
     */
    public function items(): HasMany
    {
        return $this->hasMany(ReceiptItem::class, 'receipt_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function deals()
    {
        return $this->hasMany(ReceiptDeal::class, 'receipt_id');
    }

    /**
     * @return HasMany
     */
    public function itemsToSync(): HasMany
    {
        return $this->hasMany(ReceiptItem::class, 'receipt_id')
            ->join('items', 'items.id', '=', 'receipt_items.item_id')
            ->select('receipt_items.*', 'items.sync')
            ->where('items.sync', true);
    }

    /**
     * @return HasMany
     */
    public function itemsSynced(): HasMany
    {
        return $this->hasMany(ReceiptItem::class, 'receipt_id')
            ->join('items', 'items.id', '=', 'receipt_items.item_id')
            ->select('receipt_items.*', 'items.sync', 'items.sync_id')
            ->where('items.sync', true)
            ->whereNotNull('items.sync_id');
    }

    /**
     * @return HasManyThrough
     */
    public function parentItems(): HasManyThrough
    {
        return $this->hasManyThrough(
            Item::class,
            ReceiptItem::class,
            'receipt_id',
            'id',
            'id',
            'item_id'
        );
    }

    /**
     * @return HasMany
     */
    public function transactionRewards(): HasMany
    {
        return $this->hasMany(TransactionRewards::class, 'receipt_id');
    }

    /**
     * @return HasOne
     */
    public function returnTask(): HasOne
    {
        return $this->hasOne(ReturnTask::class, 'receipt_id');
    }

    /**
     * @return HasOne
     */
    public function payments(): HasOne
    {
        return $this->hasOne(Payment::class, 'receipt_id');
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

        return $query->where('receipts.id', 'like', '%' . $search . '%')
            ->orWhereHas('buyer.profile', function ($q) use ($search) {
                $q->where('uid', 'like', '%' . $search . '%')
                    ->orWhere('email', 'like', '%' . $search . '%')
                    ->orWhere('first_name', 'like', '%' . $search . '%')
                    ->orWhere('last_name', 'like', '%' . $search . '%')
                    ->orWhere(ConstantHelper::getFullNameQuery(), 'like', '%' . $search . '%')
                    ->orWhere('business_name', 'like', '%' . $search . '%');
            })
            ->orWhereHas('trackingNumbers', function ($q) use ($search) {
                $q->where('tracking_number', 'like', '%' . $search . '%');
            })
            ->orWhereHas('items.item', function ($q) use ($search) {
                $q->where('upc', 'like', '%' . $search . '%')
                    ->orWhere('sku', 'like', '%' . $search . '%');
            });
    }

    /*
     * Filters receipts that are partially received
     */
    public function scopePartiallyReceived(Builder $query): Builder
    {
        return $query->whereRaw('items_received_qty < items_expected_qty')
            ->where('receipt_type', '=', Receipt::RECEIPT_TYPE_RECEIVING)
            ->where('items_received_qty', '!=', 0);
    }

    /*
     * Check is receipt partially received or not
     */
    public function isPartiallyReceived(): bool
    {
        // TODO: Possible need to change behaviour
        // Seams that this is not completely accurate because:
        // it check only totals but one reciept item can be
        // received more and another one less (not sure what business logic should be in such case)
        // Better to check each receipt item quantity separately and store the separate flag in the db

        return $this->receipt_type == Receipt::RECEIPT_TYPE_RECEIVING &&
            $this->items_received_qty < $this->items_expected_qty
            && $this->items_received_qty != 0 && $this->items_received_qty != null;
    }

    /**
     * @return bool
     */
    public function canSync(): bool
    {
        return $this->receipt_type == self::RECEIPT_TYPE_RECEIVING &&
            $this->status == self::STATUS_VERIFIED;
    }

    /**
     * @param string $syncedAttributes
     * @param array $newAttributes
     * @return bool
     */
    public function syncFieldsChanged(string $syncedAttributes, array $newAttributes): bool
    {
        return $syncedAttributes != json_encode($newAttributes);
    }

    /**
     * @return string
     */
    public function getDeliveryMethodName(): string
    {
        return match ($this->delivery_method) {
            self::DELIVERY_DROP_OFF => 'Drop Off',
            self::DELIVERY_SHIP_DIRECT => 'Ship Direct',
            default => '',
        };
    }

    /**
     * @return string
     */
    public function getStatusName(): string
    {
        return match ($this->status) {
            self::STATUS_VERIFIED => 'Verified',
            self::STATUS_UNVERIFIED => 'Unverified',
            default => '',
        };
    }

    /**
     * @return string
     */
    public function getTypeName(): string
    {
        if ($this->isPartiallyReceived()) {
            return 'Partially received';
        }

        return match ($this->receipt_type) {
            self::RECEIPT_TYPE_ORDER => 'Purchase order',
            self::RECEIPT_TYPE_RECEIVING => 'Receiving',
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
            'payments',
            'returnTask',
            'transactionRewards',
            'parentItems',
            'items',
            'serials',
            'trackingNumbers',
            'warehouse',
            'buyer',
            'buyer.profile',
            'createdUser',
            'createdUser.profile',
//            'items.item.imageRelation.image'
        ]);
    }

    /**
     * @return float
     */
    public function getTotalCost(): float
    {
        return $this->items->sum(function ($t) {
            return $t->cost;
        });
    }
}
