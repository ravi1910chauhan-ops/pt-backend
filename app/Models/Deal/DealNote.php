<?php

namespace App\Models\Deal;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DealNote extends Model
{
    use HasFactory;

    protected $table = 'deal_notes';

    protected $primaryKey = 'id';
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = true;

    protected $fillable = [
        'deal_id',
        'note_title',
        'note_description',
        'is_selected', // Added is_selected field
    ];

    /**
     * Get the deal that owns this note.
     */
    public function deal()
    {
        return $this->belongsTo(Deal::class, 'deal_id', 'deal_id');
    }
}
