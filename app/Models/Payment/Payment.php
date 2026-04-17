<?php

namespace App\Models\Payment;

use App\Helpers\ConstantHelper;
use App\Models\Auth\User;
use App\Models\BaseModel;
use App\Models\Receipt\Receipt;
use EloquentFilter\Filterable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Class Payment
 * @property int $id
 * @property int $user_id
 * @property int $receipt_id
 * @property int $type
 * @property int $status
 * @property double $amount
 * @property double $historical_balance
 * @property string $echeck_email
 * @property string $payto_fullname
 * @property string $memo
 * @property string $ach
 * @property string $routing_number
 * @property int $ach_type
 * @property string $ach_name
 * @property string $address
 * @property string $address2
 * @property string $apt
 * @property string $city
 * @property string $state
 * @property string $zip
 * @property string $notes
 * @property int $check_number
 * @property int $sent_at
 * @package App\Models\Payment
 */
class Payment extends BaseModel
{
    use HasFactory, Filterable;

    protected $dateFormat = 'U';

    public const STATUS_REQUESTED = 1;
    public const STATUS_PROCESSING = 2;
    public const STATUS_SENT = 3;
    public const STATUS_HOLD = 4;
    public const STATUS_VOID = 5;

    public const TYPE_ACH = 1;
    public const TYPE_CHECK = 2;
    public const TYPE_ECHECK = 3;
    public const TYPE_WIRE = 4;
    public const TYPE_QUICK_PAY = 5;

    public const ACH_TYPE_CHECKING = 1;
    public const ACH_TYPE_SAVING = 2;

    public static array $types = [
        self::TYPE_ACH,
        self::TYPE_CHECK,
        self::TYPE_ECHECK,
        self::TYPE_WIRE,
        self::TYPE_QUICK_PAY,
    ];
    public static array $achTypes = [self::ACH_TYPE_CHECKING, self::ACH_TYPE_SAVING];
    public static array $statuses = [
        self::STATUS_REQUESTED,
        self::STATUS_PROCESSING,
        self::STATUS_SENT,
        self::STATUS_HOLD,
        self::STATUS_VOID,
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'user_id',
        'receipt_id',
        'type',
        'status',
        'amount',
        'historical_balance',
        'echeck_email',
        'payto_fullname',
        'memo',
        'ach',
        'routing_number',
        'ach_type',
        'ach_name',
        'address',
        'address2',
        'apt',
        'country',
        'city',
        'state',
        'zip',
        'sent_at',
        'notes',
        'check_number',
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

    protected $casts = [
        'receipt_id' => 'integer',
        'ach_type' => 'integer',
        'zip' => 'integer',
    ];

    protected $mapFields = [
        'userId' => 'user_id',
        'receiptId' => 'receipt_id',
        'echeckEmail' => 'echeck_email',
        'payToFullName' => 'payto_fullname',
        'routingNumber' => 'routing_number',
        'achType' => 'ach_type',
        'achFullName' => 'ach_name',
        'achNumber' => 'ach',
        'checkNumber' => 'check_number',
        'createdDate' => 'created_at',
    ];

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

        return $query->whereHas('user.profile', function ($q) use ($search) {
            $q->where('uid', 'like', '%' . $search . '%')
                ->orWhere('email', 'like', '%' . $search . '%')
                ->orWhere('first_name', 'like', '%' . $search . '%')
                ->orWhere('last_name', 'like', '%' . $search . '%')
                ->orWhere(ConstantHelper::getFullNameQuery(), 'like', '%' . $search . '%')
                ->orWhere('business_name', 'like', '%' . $search . '%')
                ->orWhere('payments.id', 'like', '%' . $search . '%')
                ->orWhere('payments.receipt_id', 'like', '%' . $search . '%')
                ->orWhere('user_profiles.cell_phone', 'like', '%' . $search . '%');
        });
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

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function receipt()
    {
        return $this->belongsTo(Receipt::class, 'receipt_id');
    }

    /**
     * @param $status
     * @return string
     */
    public static function getStatusName($status): string
    {
        return match ($status) {
            self::STATUS_REQUESTED => 'Requested',
            self::STATUS_PROCESSING => 'Processing',
            self::STATUS_SENT => 'Sent',
            self::STATUS_HOLD => 'Hold',
            self::STATUS_VOID => 'Void',
            default => '',
        };
    }

    /**
     * @param $type
     * @return string
     */
    public static function getTypeName($type): string
    {
        return match ($type) {
            self::TYPE_ACH => 'ACH',
            self::TYPE_CHECK => 'Check',
            self::TYPE_ECHECK => 'E-Check',
            self::TYPE_WIRE => 'Wire',
            self::TYPE_QUICK_PAY => 'Quick Pay',
            default => '',
        };
    }

    /**
     * @return string
     */
    public function getAchTypeName(): string
    {
        return match ($this->ach_type) {
            self::ACH_TYPE_CHECKING => 'Checking',
            self::ACH_TYPE_SAVING => 'Saving',
            default => '',
        };
    }

    /**
     * @param Builder $query
     * @return Builder
     */
    public function scopeWithAll(Builder $query): Builder
    {
        return $query->with([
            'user',
            'user.profile',
        ]);
    }
}
