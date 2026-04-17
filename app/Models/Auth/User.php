<?php

namespace App\Models\Auth;

use App\Models\Backup\BackupTask;
use App\Models\CreditCharge\CreditCharge;
use App\Models\Inventory\InventoryAdjustment;
use App\Models\Invoice\Invoice;
use App\Models\Payment\Payment;
use App\Models\Profile\UserProfile;
use App\Models\Receipt\Receipt;
use App\Models\ReturnTask\ReturnTask;
use App\Models\Role\RoleRoute;
use App\Models\Serial\Serial;
use App\Models\Ticket\Ticket;
use App\Models\Ticket\TicketHistory;
use App\Models\TrackingNumber\TrackingNumber;
use App\Models\Transaction\TransactionRewards;
use EloquentFilter\Filterable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;
use Laravel\Passport\HasApiTokens;

/**
 * Class User
 * @property string $email
 * @property int $role_id
 * @property int $id
 * @property int $email_verified_at
 * @property int $phone_verified_at
 * @property int $phone_verification_requests
 * @property int $total_logins
 * @property int $status
 * @property int $created_by
 * @property int $time_offset
 * @property int $warehouse_bin_id
 * @property UserProfile $profile
 * @method static Builder|self emailNotVerified()
 * @method static Builder|self byEmail(string $email)
 * @method static Builder|self byOrder(string $defaultOrder, string $value, ?string $fieldName)
 *
 * @SuppressWarnings(PHPMD)
 * @package App\Models\Auth
 */
class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, Notifiable, HasFactory, Filterable;

    protected $dateFormat = 'U';

    public const LARAVEL_PASSPORT_CLIENT = 'Laravel Password Grant Client';

    public const STATUS_NEW = 1;
    public const STATUS_ACTIVE = 2;
    public const STATUS_BLOCKED = 3;
    public const STATUS_DELETED = 4;

    public const CREATED_BY_USER = 1;
    public const CREATED_BY_ADMIN = 2;

    public const ROLE_ADMIN = 1;
    public const ROLE_MANAGER = 2;
    public const ROLE_BUYER = 3;
    public const ROLE_RECEIVER = 4;

    public const MAX_SIGN_IN_PHONE_VERIFICATION_ATTEMPTS = 3;

    public const ROLES = [
        self::ROLE_ADMIN,
        self::ROLE_MANAGER,
        self::ROLE_BUYER,
        self::ROLE_RECEIVER,
    ];

    public const STATUSES = [
        self::STATUS_NEW,
        self::STATUS_ACTIVE,
        self::STATUS_BLOCKED,
        self::STATUS_DELETED,
    ];

    public const JOIN_REASON_CREDIT_POINTS = 1;
    public const JOIN_REASON_LATEST_DEALS = 2;
    public const JOIN_REASON_NOT_SURE = 3;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
        'uid',
        'created_by',
        'created_by_uid',
        'phone_verified_at',
        'phone_verification_requests',
        'updated_at',
        'time_offset',
        'new_email_request_exists',
        'can_be_deleted',
        'warehouse_bin_id',
        'balance',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
        'id',
        'name',
        'email_verified_at',
        'created_at',
    ];

    /**
     * @param $provider
     *
     * @return bool
     */
    public function hasProvider($provider)
    {
        foreach ($this->providers as $p) {
            if ($p->provider == $provider) {
                return true;
            }
        }

        return false;
    }

    /**
     * @return HasOne
     */
    public function profile(): HasOne
    {
        return $this->hasOne(UserProfile::class, 'user_id');
    }

    /**
     * @return HasMany
     */
    public function roleRoutes(): HasMany
    {
        return $this->hasMany(RoleRoute::class, 'role_id', 'role_id');
    }

    /**
     * @return HasMany
     */
    public function rewards(): HasMany
    {
        return $this->hasMany(TransactionRewards::class, 'user_id');
    }

    /**
     * @return HasMany
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'user_id');
    }

    /**
     * @return HasMany
     */
    public function receipts(): HasMany
    {
        return $this->hasMany(Receipt::class, 'buyer_id');
    }

    /**
     * @return HasMany
     */
    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class, 'buyer_id');
    }

    /**
     * @return HasMany
     */
    public function credits(): HasMany
    {
        return $this->hasMany(CreditCharge::class, 'buyer_id')
            ->where('type', CreditCharge::TYPE_CREDIT);
    }

    /**
     * @return HasMany
     */
    public function charges(): HasMany
    {
        return $this->hasMany(CreditCharge::class, 'buyer_id')
            ->where('type', CreditCharge::TYPE_CHARGE);
    }

    /**
     * @param Builder $query
     * @param string $email
     * @return Builder
     */
    public function scopeByEmail(Builder $query, string $email): Builder
    {
        return $query->where('email', $email);
    }

    /**
     * @param Builder $query
     * @return Builder
     */
    public function scopeEmailNotVerified(Builder $query): Builder
    {
        return $query->whereNull('email_verified_at');
    }

    /**
     * @return string
     */
    public function fullName(): string
    {
        return $this->profile ? $this->profile->first_name.' '.$this->profile->last_name :
            $this->name;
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
     * @param bool $wholesaler
     * @return Builder
     */
    public function scopeByWholesaler(Builder $query, ?bool $wholesaler): Builder
    {
        if ($wholesaler === true) {
            return $query->where('user_profiles.wholesaler', true)
                ->where('users.role_id', '=', User::ROLE_BUYER);
        }
        if ($wholesaler === false) {
            return $query->where('user_profiles.wholesaler', false)
                ->where('users.role_id', '=', User::ROLE_BUYER);
        }

        return $query;
    }

    /**
     * @return bool
     */
    public function canEnableUser(): bool
    {
        return in_array((int)$this->role_id, [User::ROLE_ADMIN, User::ROLE_MANAGER]);
    }

    /**
     * @return bool
     */
    public function isAdmin(): bool
    {
        return (int)$this->role_id === User::ROLE_ADMIN;
    }

    /**
     * @return bool
     */
    public function isManager(): bool
    {
        return (int)$this->role_id === User::ROLE_MANAGER;
    }

    /**
     * @return bool
     */
    public function isBuyer(): bool
    {
        return (int)$this->role_id === User::ROLE_BUYER;
    }

    /**
     * @return bool
     */
    public function isWholesale(): bool
    {
        return (bool)$this->profile->wholesaler;
    }

    /**
     * @return bool
     */
    public function isReciver(): bool
    {
        return (int)$this->role_id === User::ROLE_RECEIVER;
    }

    /**
     * @return bool
     */
    public function canCreateTrackingViaReceipt(): bool
    {
        return $this->isReciver();
    }

    /**
     * @return Model|HasMany|null
     */
    public function getLastAchPayment(): Model|HasMany|null
    {
        return $this->payments()->where('type', Payment::TYPE_ACH)->latest('created_at')->first();
    }

    /**
     * @return string
     */
    public function getRoleName(): string
    {
        return match ($this->role_id) {
            self::ROLE_ADMIN => 'admin',
            self::ROLE_MANAGER => 'manager',
            self::ROLE_BUYER => 'buyer',
            self::ROLE_RECEIVER => 'receiver',
            default => '',
        };
    }

    /**
     * @return string|null
     */
    public function newEmailRequestExists(): ?string
    {
        $token = UserToken::where('user_id', '=', $this->id)
            ->where('action', '=', UserToken::ACTION_CHANGE_EMAIL)->latest()->first();
        if ($token) {
            return $token->data;
        }
        return null;
    }

    /**
     * @return bool
     */
    public function emailNotificationsEnabled(): bool
    {
        return (bool)$this->profile->notifications_receiving;
    }

    /**
     * @return bool
     */
    public function canBeDeleted(): bool
    {
        if ($this->isBuyer()) {
            return $this->checkBuyerCanBeDeleted();
        }

        if ($this->isAdmin()) {
            return $this->checkAdminCanBeDeleted();
        }

        if ($this->isManager()) {
            return $this->checkManagerCanBeDeleted();
        }

        if ($this->isReciver()) {
            return $this->checkReciverCanBeDeleted();
        }

        if ($this->isWholesale()) {
            return $this->checkWholesaleCanBeDeleted();
        }

        return false;
    }

    /**
     * @return bool
     */
    public function checkBuyerCanBeDeleted(): bool
    {
        $tikets = Ticket::where('buyer_id', $this->id)->first();
        $tiketHistory = TicketHistory::where('created_by', $this->id)->first();
        $trackingNumbers = TrackingNumber::where('buyer_id', $this->id)->first();
        $receipts = Receipt::where('buyer_id', $this->id)->first();
        $invoices = Invoice::where('buyer_id', $this->id)->first();
        $payments = Payment::where('user_id', $this->id)->first();
        $creditCharges = CreditCharge::where('buyer_id', $this->id)->first();
        $returnTasks = DB::table('return_tasks')
            ->join('receipts', 'receipts.id', '=', 'return_tasks.receipt_id')
            ->where('receipts.buyer_id', $this->id)
            ->select('return_tasks.*')
            ->first();

        return !($tikets || $tiketHistory || $trackingNumbers || $receipts || $invoices ||
            $payments || $creditCharges || $returnTasks);
    }

    /**
     * @return bool
     */
    public function checkAdminCanBeDeleted(): bool
    {
        $tikets = Ticket::where('employee_id', $this->id)->first();
        $tiketHistory = TicketHistory::where('created_by', $this->id)->first();
        $adjusments = InventoryAdjustment::where('created_by', $this->id)->first();
        $serials = Serial::where('created_by', $this->id)->first();
        $trackingNumbers = TrackingNumber::where('buyer_id', $this->id)->first();
        $receipts = Receipt::where('created_by', $this->id)
            ->orWhere('buyer_id', $this->id)->first();
        $invoices = Invoice::where('created_by', $this->id)->first();
        $payments = Payment::where('user_id', $this->id)->first();
        $creditCharges = CreditCharge::where('created_by', $this->id)
            ->orWhere('buyer_id', $this->id)->first();

        $backups = null;
        try {
            $backups = BackupTask::where('created_by', $this->id)->first();
        } catch (\Exception $ex) {
            //
        }

        $returnTasks = ReturnTask::where('created_by', $this->id)->first();

        return !($tikets || $tiketHistory || $adjusments || $serials || $trackingNumbers ||
            $receipts || $invoices || $payments || $creditCharges || $backups || $returnTasks);
    }

    /**
     * @return bool
     */
    public function checkManagerCanBeDeleted(): bool
    {
        $tikets = Ticket::where('employee_id', $this->id)->first();
        $tiketHistory = TicketHistory::where('created_by', $this->id)->first();
        $adjusments = InventoryAdjustment::where('created_by', $this->id)->first();
        $serials = Serial::where('created_by', $this->id)->first();
        $trackingNumbers = TrackingNumber::where('buyer_id', $this->id)->first();
        $receipts = Receipt::where('created_by', $this->id)
            ->orWhere('buyer_id', $this->id)->first();
        $invoices = Invoice::where('created_by', $this->id)->first();
        $payments = Payment::where('user_id', $this->id)->first();
        $creditCharges = CreditCharge::where('created_by', $this->id)
            ->orWhere('buyer_id', $this->id)->first();

        $backups = null;
        try {
            $backups = BackupTask::where('created_by', $this->id)->first();
        } catch (\Exception $ex) {
            //
        }

        $returnTasks = ReturnTask::where('created_by', $this->id)->first();

        return !($tikets || $tiketHistory || $adjusments || $serials || $trackingNumbers ||
            $receipts || $invoices || $payments || $creditCharges || $backups || $returnTasks);
    }

    /**
     * @return bool
     */
    public function checkReciverCanBeDeleted(): bool
    {
        $serials = Serial::where('created_by', $this->id)->first();
        $receipts = Receipt::where('created_by', $this->id)->orWhere('buyer_id', $this->id)->first();
        $returnTasks = ReturnTask::where('created_by', $this->id)->first();

        return !($serials || $receipts || $returnTasks);
    }

    /**
     * @return bool
     */
    public function checkWholesaleCanBeDeleted(): bool
    {
        $tikets = Ticket::where('buyer_id', $this->id)->first();
        $tiketHistory = TicketHistory::where('created_by', $this->id)->first();
        $trackingNumbers = TrackingNumber::where('buyer_id', $this->id)->first();
        $receipts = Receipt::where('buyer_id', $this->id)->first();
        $invoices = Invoice::where('buyer_id', $this->id)->first();
        $payments = Payment::where('user_id', $this->id)->first();
        $creditCharges = CreditCharge::where('buyer_id', $this->id)->first();
        $returnTasks = DB::table('return_tasks')
            ->join('receipts', 'receipts.id', '=', 'return_tasks.receipt_id')
            ->where('receipts.buyer_id', $this->id)
            ->select('return_tasks.*')
            ->first();

        return !($tikets || $tiketHistory || $trackingNumbers || $receipts || $invoices ||
            $payments || $creditCharges || $returnTasks);
    }

    /**
     * @param Builder $query
     * @return Builder
     */
    public function scopeWithAll(Builder $query): Builder
    {
        return $query->with([
            'profile',
            'payments',
        ]);
    }
}
