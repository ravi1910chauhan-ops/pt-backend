<?php

namespace App\Models\ReturnTask;

use App\Models\Auth\User;
use App\Models\BaseModel;
use App\Models\Item\Item;
use App\Models\Receipt\Receipt;
use App\Models\RmaTracking\RmaTrackingNumber;
use App\Models\Ticket\Ticket;
use App\Models\TrackingNumber\TrackingNumber;
use App\Models\Warehouse\Warehouse;
use EloquentFilter\Filterable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * Class ReturnTask
 * @property int $id
 * @property int $receipt_id
 * @property int $tracking_id
 * @property int $ticket_id
 * @property int $warehouse_id
 * @property int $status
 * @property string $notes
 * @property int $created_by
 * @property int $created_at
 * @property int $updated_at
 *
 * @property Receipt $receipt
 *
 * @method static Builder|self byOrder(string $defaultOrder, string $value, ?string $fieldName)
 * @method static Builder|self bySearch(?string $search)
 * @package App\Models\ReturnTask
 */
class ReturnTask extends BaseModel
{
    use HasFactory, Filterable;

    public const STATUS_READY = 1;
    public const STATUS_HOLD = 2;
    public const STATUS_TICKET = 3;
    public const STATUS_LABEL = 4;
    public const STATUS_VOID = 5;
    public const STATUS_SENT = 6;
    public const STATUS_DISCARD = 7;
    public const STATUS_ADD = 8;

    public const STATUSES = [
        self::STATUS_READY,
        self::STATUS_HOLD,
        self::STATUS_TICKET,
        self::STATUS_LABEL,
        self::STATUS_VOID,
        self::STATUS_SENT,
        self::STATUS_DISCARD,
        self::STATUS_ADD,
    ];

    protected $dateFormat = 'U';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'receipt_id',
        'ticket_id',
        'warehouse_id',
        'status',
        'notes',
        'created_by',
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
     * The attributes that should be mapped for DB table.
     *
     * @var array
     */
    protected $mapFields = [
        'receiptId' => 'receipt_id',
        'ticketId' => 'ticket_id',
        'warehouseId' => 'warehouse_id',
        'status' => 'status',
        'notes' => 'notes',
        'createdBy' => 'created_by',
    ];

    /**
     * @return int
     */
    public function getItemsQuantity(): int
    {
        return $this->items()->sum('quantity');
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

    /**
     * @param Builder $query
     * @param string|null $search
     * @return Builder
     */
    public function scopeBySearch(Builder $query, ?string $search): Builder
    {
        if (empty($search)) {
            return $query;
        }

        return $query
            ->where('return_tasks.ticket_id', 'like', '%' . $search . '%')
            ->orWhere('return_tasks.receipt_id', 'like', '%' . $search . '%')
            ->orWhere('return_tasks.id', 'like', '%' . $search . '%')
            ->orWhereHas('trackingNumbers', function ($q) use ($search) {
                $q->where('tracking_numbers.tracking_number', 'like', '%' . $search . '%');
            })
            ->orWhereHas('rmaTrackings', function ($q) use ($search) {
                $q->where('rma_tracking_numbers.tracking_number', 'like', '%' . $search . '%');
            });
    }

    /**
     * @return HasOne
     */
    public function createdUser(): HasOne
    {
        return $this->hasOne(User::class, 'id', 'created_by');
    }

    /**
     * @return HasOne
     */
    public function ticket(): HasOne
    {
        return $this->hasOne(Ticket::class, 'id', 'ticket_id');
    }

    /**
     * @return HasOne
     */
    public function receipt(): HasOne
    {
        return $this->hasOne(Receipt::class, 'id', 'receipt_id');
    }

    /**
     * @return HasOne
     */
    public function warehouse(): HasOne
    {
        return $this->hasOne(Warehouse::class, 'id', 'warehouse_id');
    }

    public function trackingNumbers(): HasManyThrough
    {
        return $this->hasManyThrough(
            TrackingNumber::class,  // the related model
            Receipt::class,  // intermediate model
            'id',  // foreign key on intermediate model (Receipt)
            'receipt_id',  // foreign key on the related model (TrackingNumber)
            'receipt_id',  // local primary key
            'id'  // local key on the parent model
        );
    }

    /**
     * @return HasMany
     */
    public function items(): HasMany
    {
        return $this->hasMany(ReturnTaskItem::class, 'return_task_id');
    }

    /**
     * @return HasMany
     */
    public function rmaTrackings(): HasMany
    {
        return $this->hasMany(RmaTrackingNumber::class, 'return_task_id');
    }

    public function itemModels(): HasManyThrough
    {
        return $this->hasManyThrough(
            Item::class,
            ReturnTaskItem::class,
            'return_task_id',
            'id',
            'id',
            'item_id'
        );
    }

    /**
     * @param mixed $value
     * @return string
     */
    public static function getStatusName(mixed $value): string
    {
        $result = '';
        $value = explode(',', $value);
        if (is_array($value)) {
            foreach ($value as $content) {
                $result .= match ((int)$content) {
                    self::STATUS_READY => 'Ready',
                    self::STATUS_HOLD => 'Hold',
                    self::STATUS_TICKET => 'Ticket',
                    self::STATUS_LABEL => 'Label',
                    self::STATUS_VOID => 'Void',
                    self::STATUS_SENT => 'Sent',
                    self::STATUS_DISCARD => 'Discard',
                    self::STATUS_ADD => 'Add',
                    default => '',
                } . ' ';
            }
        }
        return trim($result);
    }

    /**
     * @return string
     */
    public function getItemsSku(): string
    {
        $sku = [];
        $items = $this->items;
        foreach ($items as $item) {
            if ($item->item) {
                $sku[] = $item->item->sku;
            }
        }
        return implode(', ', $sku);
    }
}
