<?php

namespace App\Models\Inventory;

use App\Models\Auth\User;
use App\Models\Item\Item;
use App\Models\Warehouse\Warehouse;
use EloquentFilter\Filterable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class InventoryAdjustment
 * @property int $id
 * @property int $warehouse_id
 * @property int $item_id
 * @property int $quantity
 * @property float $cost
 * @property string $notes
 * @property double $total_cost
 * @property int $created_by
 * @property int $created_at
 * @property int $updated_at
 * @method static Builder|self byOrder(string $defaultOrder, string $value, ?string $fieldName)
 * @package App\Models\Inventory
 */
class InventoryAdjustment extends Model
{
    use HasFactory, Filterable;

    public const STATUS_ENABLED = 1;
    public const STATUS_DISABLED = 2;

    protected $dateFormat = 'U';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'warehouse_id',
        'item_id',
        'quantity',
        'cost',
        'notes',
        'total_cost',
        'created_by',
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
    public function getTotalCost(): float
    {
        return $this->cost * $this->quantity;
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
     * @return bool
     */
    public function isActive(): bool
    {
        if ($this->item->status == Item::STATUS_ENABLED) {
            return true;
        }
        return false;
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
    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class, 'warehouse_id', 'id');
    }

    /**
     * @return BelongsTo
     */
    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class, 'item_id', 'id');
    }

    /**
     * @return bool
     */
    public function canSync(): bool
    {
        return true;
    }
    
    /**
     * @param Builder $query
     * @return Builder
     */
    public function scopeWithAll(Builder $query): Builder
    {
        return $query->with([
            'item',
            'item.imageRelation',
            'item.imageRelation.image',
            'item.imageRelation.image.child',
            'warehouse',
            'user',
            'user.profile',
        ]);
    }
}
