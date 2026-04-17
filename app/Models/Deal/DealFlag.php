<?php

namespace App\Models\Deal;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DealFlag extends Model
{
    use HasFactory;

    protected $table = 'deal_flags';

    protected $primaryKey = 'id';
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = true;

    protected $fillable = [
        'deal_id',
        'flag_title',
        'flag_color',
        'is_selected', // Added is_selected field
    ];

    /**
     * Get the deal associated with this flag.
     */
    public function deal()
    {
        return $this->belongsTo(Deal::class, 'deal_id', 'deal_id');
    }
}
