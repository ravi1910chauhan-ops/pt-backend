<?php

namespace App\Models\RmaTracking;

use App\Models\Auth\User;
use App\Models\BaseModel;
use App\Models\ReturnTask\ReturnTask;
use EloquentFilter\Filterable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * Class RmaTrackingNumber
 * @property int $id
 * @property int $return_task_id
 * @property int $notes
 * @property string $tracking_number
 * @property int $created_by
 * @property int $created_at
 * @property int $updated_at
 * @method static Builder|self byOrder(string $defaultOrder, string $value, ?string $fieldName)
 * @method static Builder|self bySearch(?string $search)
 * @package App\Models\RmaTracking
 */
class RmaTrackingNumber extends BaseModel
{
    use HasFactory, Filterable;

    protected $dateFormat = 'U';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'return_task_id',
        'tracking_number',
        'notes',
        'created_by',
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
     * The attributes that should be mapped for DB table.
     *
     * @var array
     */
    protected $mapFields = [
        'returnTaskId' => 'return_task_id',
        'trackingNumber' => 'tracking_number',
        'createdBy' => 'created_by',
    ];

    /**
     * Use this method for checking rma items count
     * @return bool
     */
    public function checkItemsQuantity(): bool
    {
        $rmaItemsCount = $this->rmaItems()->sum('quantity');
        $returnTaskItemsCount = $this->returnTask ? $this->returnTask->checkItemsQuantity : 0;

        return $rmaItemsCount === $returnTaskItemsCount;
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
     * @return HasOne
     */
    public function createdUser(): HasOne
    {
        return $this->hasOne(User::class, 'id', 'created_by');
    }

    /**
     * @return HasOne
     */
    public function returnTask(): HasOne
    {
        return $this->hasOne(ReturnTask::class, 'id', 'return_task_id');
    }

    /**
     * @return HasMany
     */
    public function rmaItems(): HasMany
    {
        return $this->hasMany(RmaTrackingNumberItem::class, 'rma_tracking_id');
    }
}
