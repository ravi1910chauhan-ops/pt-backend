<?php

namespace App\Models\Item;

use App\Models\BoxType\BoxType;
use App\Models\Image\ImageRelation;
use App\Models\Inventory\InventoryAdjustment;
use App\Models\Invoice\InvoiceItem;
use App\Models\Receipt\Receipt;
use App\Models\Receipt\ReceiptItem;
use App\Models\Serial\Serial;
use App\Models\Serial\SerialHistory;
use EloquentFilter\Filterable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * Class Item
 * @property int $id
 * @property string $upc
 * @property string $upc_link
 * @property bool $exists_on_upc_db
 * @property string $title
 * @property string $sku
 * @property float $cost
 * @property float $calculated_cost
 * @property int $calculated_cost_at
 * @property float $commission
 * @property int $sellercloud_serial_required
 * @property bool $sync
 * @property string $sync_id
 * @property string $sync_status
 * @property string $sync_images_status
 * @property int $status
 * @property int $inventory
 * @property int|null $required_serial_length
 * @property int|null $box_type_id
 * @property float|null $box_weight
 * @property int|null $box_quantity
 * @property float $total_cost
 * @property int $created_at
 * @property int $updated_at
 *
 * @property BoxType|null $boxType
 *
 * @method static Builder|self byOrder(string $defaultOrder, string $value, ?string $fieldName)
 * @method static Builder|self byOrderInventory(string $defaultOrder, string $value, ?string $fieldName)
 * @method static Builder|self bySkuUpc(string $value)
 * @method static Builder|self bySkuUpcIn(array $value)
 * @package App\Models\Item
 */
class Item extends Model
{
    use HasFactory, Filterable;

    public const STATUS_ENABLED = 1;
    public const STATUS_DISABLED = 2;

    // protected $dateFormat = 'U';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'upc',
        'upc_url',
        'exists_on_upc_db',
        'title',
        'sku',
        'cost',
        'calculated_cost',
        'double_verify',
        'serial_required',
        'sellercloud_serial_required',
        'model',
        'part_number',
        'brand',
        'asin',
        'required_serial_length',
        'description', 
        'color',
        'dimension',
        'weight',
        'price',
        'status',
        'created_in_receipt',
        'inventory',
        'commission',
        'box_quantity',
        'box_weight',
        'box_type_id',
        'sync',
        'sync_id',
        'sync_status',
        'sync_images_status',
        'total_cost',
        'can_be_deleted',
        'receive_by_date',
        'calculated_cost_at',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'created_at',
        'updated_at',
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
     * @param string $defaultOrder
     * @param string|null $value
     * @param string|null $fieldName
     * @return Builder
     */
    public function scopeByOrderInventory(
        Builder $query,
        string  $defaultOrder,
        ?string $value,
        ?string $fieldName
    ): Builder {
        return $fieldName && $value ? $query->orderBy($fieldName, $value) :
            $query->orderBy($defaultOrder, 'ASC');
    }

    /**
     * @param Builder $query
     * @param array $value
     * @return Builder
     */
    public function scopeBySkuUpc(Builder $query, string $value): Builder
    {
        return $query->where('sku', $value)->orWhere('upc', $value);
    }

    /**
     * @param Builder $query
     * @param array $value
     * @return Builder
     */
    public function scopeBySkuUpcIn(Builder $query, array $value): Builder
    {
        return $query->whereIn('sku', $value)->orWhereIn('upc', $value);
    }

    /**
     * @return bool
     */
    public function canBeDeleted(): bool
    {
        if ($this->inventoryAdjustments()->count() > 0 || $this->receipts()->count() > 0) {
            return false;
        }

        return true;
    }

    public function boxType(): BelongsTo
    {
        return $this->belongsTo(BoxType::class);
    }

    /**
     * @return HasMany
     */
    public function inventoryAdjustments(): HasMany
    {
        return $this->hasMany(InventoryAdjustment::class, 'item_id');
    }

    /**
     * @return HasOne
     */
    public function imageRelation(): HasOne
    {
        return $this->hasOne(ImageRelation::class, 'model_id')->where('model', ImageRelation::MODEL_ITEM);
    }

    /**
     * @return HasMany
     */
    public function receipts(): HasMany
    {
        return $this->hasMany(ReceiptItem::class, 'item_id');
    }

    /**
     * @return HasManyThrough
     */
    public function receiptModels(): HasManyThrough
    {
        return $this->hasManyThrough(
            Receipt::class,
            ReceiptItem::class,
            'item_id',
            'id',
            'id',
            'receipt_id'
        );
    }

    /**
     * @return HasMany
     */
    public function serials(): HasMany
    {
        return $this->hasMany(Serial::class, 'item_id');
    }

    /**
     * @return HasManyThrough
     */
    public function serialHistories(): HasManyThrough
    {
        return $this->hasManyThrough(
            SerialHistory::class,
            Serial::class,
            'item_id',
            'serial_id',
            'id',
            'id'
        );
    }

    /**
     * @return HasMany
     */
    public function invoices(): HasMany
    {
        return $this->hasMany(InvoiceItem::class, 'item_id');
    }

    /**
     * @return string
     */
    public function getStatusName(): string
    {
        return match ($this->status) {
            self::STATUS_ENABLED => 'Active',
            self::STATUS_DISABLED => 'Inactive',
            default => '',
        };
    }

    /**
     * @return bool
     */
    public function canSync(): bool
    {
        return (int)$this->sync === SynchronizeTask::MODE_SYNC;
    }

    /**
     * @param Builder $query
     * @return Builder
     */
    public function scopeWithAll(Builder $query): Builder
    {
        return $query->with(['imageRelation', 'imageRelation.image']);
    }
}
