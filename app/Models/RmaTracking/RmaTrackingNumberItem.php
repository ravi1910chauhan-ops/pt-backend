<?php

namespace App\Models\RmaTracking;

use App\Models\ReturnTask\ReturnTaskItem;
use App\Models\ReturnTask\ReturnTaskItemSerial;
use EloquentFilter\Filterable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use App\Models\BaseModel;

/**
 * Class RmaTrackingNumberItem
 * @property int $id
 * @property int $rma_tracking_id
 * @property int $return_item_id
 * @property int $return_serial_id
 * @property int $quantity
 * @property int $created_at
 * @property int $updated_at
 * @method static Builder|self byOrder(string $defaultOrder, string $value, ?string $fieldName)
 * @method static Builder|self bySearch(?string $search)
 * @package App\Models\RmaTracking
 */
class RmaTrackingNumberItem extends BaseModel
{
    use HasFactory, Filterable;

    protected $dateFormat = 'U';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'rma_tracking_id',
        'return_item_id',
        'return_serial_id',
        'quantity',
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
     * @return HasOne
     */
    public function returnItem(): HasOne
    {
        return $this->hasOne(ReturnTaskItem::class, 'id', 'return_item_id');
    }

    /**
     * @return HasOne
     */
    public function rmaTrackingNumber(): HasOne
    {
        return $this->hasOne(RmaTrackingNumber::class, 'id', 'rma_tracking_id');
    }


    /**
     * @return HasOne
     */
    public function returnSerial(): HasOne
    {
        return $this->hasOne(ReturnTaskItemSerial::class, 'id', 'return_serial_id');
    }
}
