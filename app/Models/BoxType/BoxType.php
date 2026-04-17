<?php

namespace App\Models\BoxType;

use App\Components\Scopes\Orderable;
use App\Models\Item\Item;
use EloquentFilter\Filterable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Class BoxType
 *
 * @property int $id
 * @property string $name
 * @property float $length
 * @property float $width
 * @property float $height
 * @property int $created_at
 * @property int $updated_at
 *
 * @property Item[] $items
 */
class BoxType extends Model
{
    use HasFactory;
    use Orderable;
    use Filterable;

    protected $dateFormat = 'U';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'length',
        'width',
        'height'
    ];

    /** relations */
    public function items(): HasMany
    {
        return $this->hasMany(Item::class);
    }
}
