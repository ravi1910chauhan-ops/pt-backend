<?php

namespace App\Models\Image;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class ImageRelation
 * @property int $id
 * @property int $model
 * @property int $model_id
 * @property int $image_id
 * @property int $created_at
 * @property int $updated_at
 * @method static Builder|self byOrder(string $defaultOrder, string $value, ?string $fieldName)
 * @package App\Models\ImageRelation
 */
class ImageRelation extends Model
{
    use HasFactory;

    public const MODEL_ITEM = 1;

    public static array $models = [
        self::MODEL_ITEM,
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
        'image_id',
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
     * @return BelongsTo
     */
    public function image(): BelongsTo
    {
        return $this->belongsTo(Image::class, 'image_id', 'id');
    }
}
