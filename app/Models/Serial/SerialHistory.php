<?php

namespace App\Models\Serial;

use App\Models\Invoice\Invoice;
use App\Models\Receipt\Receipt;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use \EloquentFilter\Filterable  ;

/**
 * Class Serial
 * @property int $id
 * @property int $serial_id
 * @property int $receipt_id            
 * @property int $invoice_id
 * @property int $created_at
 * @property int $updated_at
 * @method static Builder|self byOrder(string $defaultOrder, string $value, ?string $fieldName)
 * @package App\Models\Serial
 */
class SerialHistory extends Model
{
    use HasFactory, Filterable;

    protected $dateFormat = 'U';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'serial_id',
        'receipt_id',
        'invoice_id',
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

        return $query->whereHas('serialModel', function ($q) use ($search) {
            $q->where('serial', 'like', '%' . $search . '%');
        })->orWhereHas('serialModel.item', function ($q) use ($search) {
            $q->where('sku', 'like', '%' . $search . '%');
        });
    }

    /**
     * @return BelongsTo
     */
    public function serialModel(): BelongsTo
    {
        return $this->belongsTo(Serial::class, 'serial_id', 'id');
    }

    /**
     * @return BelongsTo
     */
    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class, 'invoice_id', 'id');
    }

    /**
     * @return BelongsTo
     */
    public function receipt(): BelongsTo
    {
        return $this->belongsTo(Receipt::class, 'receipt_id', 'id');
    }
    
    /**
     * @param Builder $query
     * @return Builder
     */
    public function scopeWithAll(Builder $query): Builder
    {
        return $query->with([
            'serialModel',
            'serialModel.user.profile',
            'serialModel.item',
            'receipt',
            'receipt.buyer',
            'receipt.buyer.profile',
        ]);
    }
}
