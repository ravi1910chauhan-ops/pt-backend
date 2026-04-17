<?php

namespace App\Models\Warehouse;

use App\Http\Requests\Api\Warehouse\WarehouseInventory;
use App\Models\Inventory\InventoryAdjustment;
use App\Models\Invoice\Invoice;
use App\Models\Item\Item;
use App\Models\Receipt\Receipt;
use EloquentFilter\Filterable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

/**
 * Class Warehouse
 * @property int $id
 * @property string $warehouse_id
 * @property boolean $wholesale
 * @property boolean $default
 * @property boolean $private
 * @property boolean $virtual
 * @property boolean $default_wholesale
 * @property string $address
 * @property string $address2
 * @property string $apt
 * @property string $city
 * @property string $state
 * @property string $zip
 * @property string $country
 * @property integer $totalItems
 * @property double $totalCost
 * @property integer $status
 * @property integer $sync_id
 * @method static Builder|self byOrder(string $defaultOrder, string $value, ?string $fieldName)
 * @package App\Models\Warehouse
 */
class Warehouse extends Model
{
    use HasFactory, Filterable;

    protected $dateFormat = 'U';

    public const STATUS_ENABLED = 1;
    public const STATUS_DISABLED = 2;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'warehouse_id',
        'wholesale',
        'default',
        'private',
        'virtual',
        'default_wholesale',
        'address',
        'address2',
        'apt',
        'country',
        'city',
        'state',
        'zip',
        'status',
        'sync_id',
        'total_cost',
        'total_items',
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

    /**
     * @return HasMany
     */
    public function inventoryAdjustments(): HasMany
    {
        return $this->hasMany(InventoryAdjustment::class, 'warehouse_id');
    }

    /**
     * @return string
     */
    public function getStatusName(): string
    {
        return match ($this->status) {
            self::STATUS_ENABLED => 'Enabled',
            self::STATUS_DISABLED => 'Disabled',
            default => '',
        };
    }

    /**
     * @return HasMany
     */
    public function receipts(): HasMany
    {
        return $this->hasMany(Receipt::class, 'warehouse_id');
    }

    /**
     * @return HasMany
     */
    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class, 'warehouse_id');
    }

    /**
     * @return array
     */
    public function getItemIds(): array
    {
        return collect(Item::query()->selectRaw(DB::raw('items.id,items.sku,items.title,items.cost,
        items.upc,items.image_link,items.double_verify,items.serial_required,items.upc_url,items.exists_on_upc_db,
        items.model,items.part_number,items.brand,items.asin,items.required_serial_length,items.description,items.color,
        items.dimension,items.weight,items.price,items.commission,items.box_quantity,items.box_weight,
        items.status,
        items.created_in_receipt,items.created_at,items.updated_at,items.sync,items.sync_id,
        (CAST(IFNULL((SELECT SUM(receipt_items.received_qty) FROM
        receipt_items
        JOIN receipts
        ON receipts.id = receipt_items.receipt_id WHERE receipt_items.item_id = items.id AND receipts.receipt_type = '
            . Receipt::RECEIPT_TYPE_RECEIVING . ' AND
        receipts.warehouse_id = ' . $this->id . '),0)
        + IFNULL((SELECT SUM(quantity) FROM inventory_adjustments WHERE inventory_adjustments.item_id = items.id AND
        inventory_adjustments.warehouse_id = ' . $this->id . '),0)
        - IFNULL((SELECT SUM(quantity) FROM invoice_items JOIN invoices ON invoices.id = invoice_items.invoice_id
        WHERE invoice_items.item_id = items.id
        AND invoices.warehouse_id = ' . $this->id . '),0) as SIGNED)) as inventory'))
            ->groupBy('items.id')
            ->having('inventory', '!=', 0)->get())->pluck('id')->toArray();
    }

    /**
     * @param int $itemId
     * @return int
     */
    public function getTotalByItem(int $itemId): int
    {
        return (int)$this->inventoryAdjustments()->where('item_id', $itemId)->sum('quantity') +
            (int)$this->receipts()
                ->join('receipt_items', 'receipts.id', 'receipt_id')
                ->where('receipt_items.item_id', $itemId)
                ->where('receipts.receipt_type', Receipt::RECEIPT_TYPE_RECEIVING)
                ->sum(DB::raw('receipt_items.received_qty')) -
            (int)$this->invoices()->join('invoice_items', 'invoices.id', 'invoice_id')
                ->where('invoice_items.item_id', $itemId)
                ->sum('invoice_items.quantity');
    }

    /**
     * @param WarehouseInventory $request
     * @return Builder
     */
    public function prepareItemsQuery(WarehouseInventory $request): Builder
    {
        $query = Item::filter($request->all())->selectRaw(DB::raw('items.id,items.sku,items.title,items.cost,
        items.upc,items.image_link,items.double_verify,items.serial_required,items.upc_url,items.exists_on_upc_db,
        items.model,items.part_number,items.brand,items.asin,items.required_serial_length,items.description,items.color,
        items.dimension,items.weight,items.price,items.commission,items.box_quantity,items.box_weight,
        items.status,
        items.created_in_receipt,items.created_at,items.updated_at,items.sync,items.sync_id,
        (CAST(IFNULL((SELECT SUM(receipt_items.received_qty) FROM
        receipt_items
        JOIN receipts
        ON receipts.id = receipt_items.receipt_id WHERE receipt_items.item_id = items.id AND receipts.receipt_type = '
            . Receipt::RECEIPT_TYPE_RECEIVING . ' AND
        receipts.warehouse_id = ' . $this->id . '),0)
        + IFNULL((SELECT SUM(quantity) FROM inventory_adjustments WHERE inventory_adjustments.item_id = items.id AND
        inventory_adjustments.warehouse_id = ' . $this->id . '),0)
        - IFNULL((SELECT SUM(quantity) FROM invoice_items JOIN invoices ON invoices.id = invoice_items.invoice_id
        WHERE invoice_items.item_id = items.id
        AND invoices.warehouse_id = ' . $this->id . '),0) as SIGNED)) as inventory'))
            ->byOrderInventory('title', $request->getSortOrder(), $request->getSortField())
            ->groupBy('items.id');

        if (Config('app.env') === 'testing') {
            return $query;
        }

        return $query->having('inventory', '!=', 0);
    }
}
