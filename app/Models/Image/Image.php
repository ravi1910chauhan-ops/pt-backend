<?php

namespace App\Models\Image;

use App\Models\Auth\User;
use App\Models\Item\Item;
use App\Models\Warehouse\Warehouse;
use EloquentFilter\Filterable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use phpseclib3\Math\PrimeField\Integer;

/**
 * Class Image
 * @property int $id
 * @property int $parent_id
 * @property string $url
 * @property string $url_modified
 * @property float $file_size
 * @property float $file_size_modified
 * @property int $created_at
 * @property int $updated_at
 * @method static Builder|self byOrder(string $defaultOrder, string $value, ?string $fieldName)
 * @package App\Models\Image
 */
class Image extends Model
{
    use HasFactory;

    protected $dateFormat = 'U';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'parent_id',
        'url',
        'file_size',
        'url_modified',
        'file_size_modified',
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
     * @return HasMany
     */
    public function items(): HasMany
    {
        return $this->hasMany(ImageRelation::class, 'image_id', 'id')->where('model', ImageRelation::MODEL_ITEM);
    }

    public function child(): BelongsTo
    {
        return $this->belongsTo(Image::class, 'id', 'parent_id');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Image::class, 'parent_id', 'id');
    }
}
