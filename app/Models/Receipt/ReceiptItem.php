<?php

namespace App\Models\Receipt;

use App\Models\Item\Item;
use EloquentFilter\Filterable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class ReceiptItem
 * @property int $id
 * @property int $receipt_id
 * @property int $item_id
 * @property int $quantity
 * @property double $cost
 * @property double $commission
 * @property double $total_cost
 * @property int $received_qty
 * @property int $expected_qty
 * @property int $created_at
 * @property int $updated_at
 * @package App\Models\Receipt
 */
class ReceiptItem extends Model
{
    use HasFactory, Filterable;

    protected $dateFormat = 'U';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'receipt_id',
        'item_id',
        'quantity',
        'received_qty',
        'expected_qty',
        'cost',
        'total_cost',
        'commission',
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
     * @param Builder $query
     * @param string $defaultOrder
     * @param string|null $value
     * @param string|null $fieldName
     * @return Builder
     */
    public function scopeByOrder(Builder $query, string $defaultOrder, ?string $value, ?string $fieldName): Builder
    {
        return $fieldName && $value ? $query->orderBy($fieldName, $value) :
            $query->orderBy($defaultOrder, 'ASC');
    }

    /**
     * @return BelongsTo
     */
    public function receipt(): BelongsTo
    {
        return $this->belongsTo(Receipt::class, 'receipt_id');
    }

    /**
     * @return BelongsTo
     */
    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class, 'item_id')->orderBy('title');
    }

    /**
     * @return float
     */
    public function getTotalPrice(): float
    {
        return (double)($this->received_qty * ($this->cost + $this->commission));
    }
}
