<?php

// namespace App\Models\Deal;

// use Illuminate\Database\Eloquent\Model;
// use Illuminate\Database\Eloquent\Relations\BelongsTo;

// class DealCommitment extends Model
// {
//     protected $table = 'deal_commitments';

//     protected $fillable = [
//         'user_id',
//         'deal_id',
//         'committed_at',
//     ];

//     protected $casts = [
//         'committed_at' => 'datetime',
//     ];

//     public $timestamps = true;

//     /**
//      * Get the deal associated with this commitment.
//      *
//      * @return BelongsTo
//      */
//     public function deal(): BelongsTo
//     {
//         return $this->belongsTo(\App\Models\Deal::class, 'deal_id', 'id');
//     }

//     /**
//      * Get the user associated with this commitment.
//      *
//      * @return BelongsTo
//      */
//     public function user(): BelongsTo
//     {
//         return $this->belongsTo(\App\Models\User::class, 'user_id', 'id');
//     }
// }

namespace App\Models\Deal;

use Illuminate\Database\Eloquent\Model;

class DealCommitment extends Model
{
    protected $table = 'deal_commitments';

    protected $fillable = [
        'deal_id',
        'user_id',
        'committed_at',
        'updated_at', // Include updated_at in fillable
    ];

    protected $casts = [
        'committed_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Disable automatic created_at handling
    public $timestamps = false;

    public function deal()
    {
        return $this->belongsTo(\App\Models\Deal\Deal::class, 'deal_id', 'deal_id');
    }

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class, 'user_id');
    }

    public function commitmentItems()
    {
        return $this->hasMany(\App\Models\Deal\DealCommitmentItem::class, 'commitment_id');
    }

    // Override boot method to set committed_at and updated_at manually
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->committed_at = $model->committed_at ?? now();
            $model->updated_at = $model->updated_at ?? now();
        });

        static::updating(function ($model) {
            $model->updated_at = now();
        });
    }
}