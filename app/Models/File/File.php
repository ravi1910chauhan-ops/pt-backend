<?php

namespace App\Models\File;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\File\FileRelation;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class File
 * @property int $id
 * @property string $url
 * @property string $url_modified
 * @property float $file_size
 * @property float $file_size_modified
 * @property int $created_at
 * @property int $updated_at
 * @property int $deleted_at
 * @method static Builder|self byOrder(string $defaultOrder, string $value, ?string $fieldName)
 * @package App\Models\File
 */
class File extends Model
{
    use HasFactory, SoftDeletes;

    protected $dateFormat = 'U';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'url',
        'file_size',
        'url_modified',
        'file_size_modified'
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
        'deleted_at',
    ];

    /**
     * @return HasMany
     */
    public function tickets(): HasMany
    {
        return $this->hasMany(FileRelation::class, 'file_id', 'id')
            ->where('deleted_at', null)->where('model', FileRelation::MODEL_TICKET);
    }
    
    /**
     * @return BelongsTo
     */
    public function file(): BelongsTo
    {
        return $this->belongsTo(FileRelation::class, 'file_id', 'id')->where('deleted_at', null);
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
