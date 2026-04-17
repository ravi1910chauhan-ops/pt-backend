<?php

namespace App\Models\TrackingNumber;

use App\Models\Auth\User;
use App\Models\Invoice\Invoice;
use EloquentFilter\Filterable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Courier\Courier;

/**
 * Class InvoiceTrackingNumber
 * @property int $id
 * @property int $courier_id
 * @property int $invoice_id
 * @property string $tracking_number
 * @property int $created_by
 * @property int $shipping_date
 * @property int $received_date
 * @property int $delivered_date
 * @property int $created_at
 * @property int $updated_at
 * @package App\Models\TrackingNumber
 */
class InvoiceTrackingNumber extends Model
{
    use HasFactory, Filterable;

    protected $dateFormat = 'U';

    protected $casts = [
      'potential_couriers' => 'array'
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'courier_id',
        'invoice_id',
        'tracking_number',
        'created_by',
        'potential_couriers',
        'shipping_date',
        'received_date',
        'delivered_date',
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
     * @return BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    /**
     * @return BelongsTo
     */
    public function courier(): BelongsTo
    {
        return $this->belongsTo(Courier::class, 'courier_id', 'id');
    }

    /**
     * @return BelongsTo
     */
    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class, 'invoice_id', 'id');
    }
}
