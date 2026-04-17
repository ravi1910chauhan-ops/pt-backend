<?php

namespace App\Models\ReturnTask;

use EloquentFilter\Filterable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use App\Models\BaseModel;

/**
 * Class ReturnTaskItemSerial
 * @property int $id    
 * @property int $return_task_item_id
 * @property string $serial 
 * @property int $created_at
 * @property int $updated_at
 * @method static Builder|self byOrder(string $defaultOrder, string $value, ?string $fieldName)
 * @method static Builder|self bySearch(?string $search)
 * @package App\Models\ReturnTask
 */
class ReturnTaskItemSerial extends BaseModel
{
    use HasFactory, Filterable;

    protected $dateFormat = 'U';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        '$return_task_item_id',
        'serial',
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
    public function returnTaskItem(): HasOne
    {
        return $this->hasOne(ReturnTaskItem::class, 'id', 'return_task_item_id');
    }
}
