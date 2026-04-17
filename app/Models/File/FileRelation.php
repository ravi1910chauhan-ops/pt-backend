<?php

namespace App\Models\File;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class FileRelation
 * @property int $id
 * @property int $model
 * @property int $model_id
 * @property int $file_id
 * @property int $created_at
 * @property int $updated_at
 * @property int $deleted_at
 * @method static Builder|self byOrder(string $defaultOrder, string $value, ?string $fieldName)
 * @package App\Models\FileRelation
 */
class FileRelation extends Model
{
    use HasFactory, SoftDeletes;

    public const MODEL_TICKET = 1;
    public const MODEL_TICKET_HISTORY = 2;
    public const MODEL_RETURN_TASK = 3;

    public static array $models = [
        self::MODEL_TICKET,
        self::MODEL_TICKET_HISTORY,
        self::MODEL_RETURN_TASK,
    ];

    protected $dateFormat = 'U';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'model',
        'model_id',
        'file_id',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'updated_at',
        'created_at',
        'deleted_at',
    ];

    /**
     * @return BelongsTo
     */
    public function file(): BelongsTo
    {
        return $this->belongsTo(File::class, 'file_id', 'id')->where('deleted_at', null);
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
}
