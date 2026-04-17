<?php

namespace App\Models\Ticket;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Ticket\TicketType;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * Class TicketTypeRelation
 * @property int $id
 * @property int $ticket_id
 * @property int $ticket_type_id
 * @property int $created_at
 * @property int $updated_at
 * @method static Builder|self byOrder(string $defaultOrder, string $value, ?string $fieldName)
 * @package App\Models\TicketTypeRelation
 */
class TicketTypeRelation extends Model
{
    use HasFactory;

    protected $dateFormat = 'U';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'ticket_id',
        'ticket_type_id',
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
     * @return HasOne
     */
    public function type(): HasOne
    {
        return $this->hasOne(TicketType::class, 'id', 'ticket_type_id');
    }
}
