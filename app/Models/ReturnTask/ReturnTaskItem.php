<?php

namespace App\Models\ReturnTask;

use App\Models\BaseModel;
use App\Models\File\FileRelation;
use App\Models\Item\Item;
use EloquentFilter\Filterable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * Class ReturnTaskItem
 * @property int $id
 * @property int $return_task_id
 * @property int $item_id
 * @property int $quantity
 * @property int $type
 * @property string $description
 * @property int $created_at
 * @property int $updated_at
 * @method static Builder|self byOrder(string $defaultOrder, string $value, ?string $fieldName)
 * @method static Builder|self bySearch(?string $search)
 * @package App\Models\ReturnTask
 */
class ReturnTaskItem extends BaseModel
{
    use HasFactory, Filterable;

    public const TYPE_DAMAGE = 1;
    public const TYPE_EMPTY = 2;
    public const TYPE_WRONG = 3;
    public const TYPE_INACTIVE = 4;
    public const TYPE_BUYER_REQUEST = 5;

    public const TYPES = [
        self::TYPE_DAMAGE,
        self::TYPE_EMPTY,
        self::TYPE_WRONG,
        self::TYPE_INACTIVE,
        self::TYPE_BUYER_REQUEST,
    ];

    protected $dateFormat = 'U';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'return_task_id',
        'item_id',
        'quantity',
        'type',
        'description',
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
        'itemId' => 'item_id',
        'ticketId' => 'ticket_id',
        'quantity' => 'quantity',
        'type' => 'type',
        'description' => 'description',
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
    public function returnTask(): HasOne
    {
        return $this->hasOne(ReturnTask::class, 'id', 'return_task_id');
    }

    /**
     * @return HasOne
     */
    public function item(): HasOne
    {
        return $this->hasOne(Item::class, 'id', 'item_id');
    }


    /**
     * @return HasMany
     */
    public function serials(): HasMany
    {
        return $this->hasMany(ReturnTaskItemSerial::class, 'return_task_item_id');
    }

    /**
     * @return HasMany
     */
    public function fileRelations(): hasMany
    {
        return $this->hasMany(FileRelation::class, 'model_id')->where('model', FileRelation::MODEL_RETURN_TASK);
    }

    /**
     * @param mixed $value
     * @return string
     */
    public static function getTypeName(mixed $value): string
    {
        $result = '';
        $value = explode(',', $value);
        if (is_array($value)) {
            foreach ($value as $content) {
                $result .= match ((int)$content) {
                    self::TYPE_DAMAGE => 'Item Damage',
                    self::TYPE_EMPTY => 'Empty package',
                    self::TYPE_WRONG => 'Wrong Item Received',
                    self::TYPE_INACTIVE => 'Inactive Item',
                    self::TYPE_BUYER_REQUEST => 'Buyer request',
                    default => '',
                } . ' ';
            }
        }
        return trim($result);
    }
}
`1