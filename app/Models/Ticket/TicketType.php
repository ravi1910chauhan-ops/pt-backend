<?php

namespace App\Models\Ticket;

use EloquentFilter\Filterable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use \Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class TicketType
 * @property int $id
 * @property string $title
 * @property bool $is_used
 * @property int $created_at
 * @property int $updated_at
 * @method static Builder|self byOrder(string $defaultOrder, string $value, ?string $fieldName)
 * @package App\Models\TicketType
 */
class TicketType extends Model
{
    use HasFactory, Filterable, SoftDeletes;

    protected $dateFormat = 'U';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'title',
        'is_used',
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
            $query->orderBy($defaultOrder, 'ASC');
    }
}
