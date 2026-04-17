<?php

namespace App\Models\Ticket;

use App\Helpers\ConstantHelper;
use App\Models\Auth\User;
use App\Models\BaseModel;
use App\Models\File\FileRelation;
use App\Models\ReturnTask\ReturnTask;
use EloquentFilter\Filterable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class Ticket
 * @property int $id
 * @property int $buyer_id
 * @property int $employee_id
 * @property int $type_id
 * @property string $title
 * @property string $description
 * @property int $priority
 * @property int $status
 * @property int $last_message_role
 * @property int $created_at
 * @property int $updated_at
 * @property int $deleted_at
 * @method static Builder|self byOrder(string $defaultOrder, string $value, ?string $fieldName)
 * @method static Builder|self bySearch(?string $search)
 * @package App\Models\Ticket
 */
class Ticket extends BaseModel
{
    use HasFactory, Filterable, SoftDeletes;

    public const PRIORITY_LOW = 1;
    public const PRIORITY_MEDIUM = 2;
    public const PRIORITY_CRITICAL = 3;

    public const STATUS_ACTIVE = 1;
    public const STATUS_INACTIVE = 2;

    public const LAST_MESSAGE_BUYER = 1;
    public const LAST_MESSAGE_EMPLOYEE = 2;

    public const PRIORITIES = [
        self::PRIORITY_LOW,
        self::PRIORITY_MEDIUM,
        self::PRIORITY_CRITICAL,
    ];

    public const STATUSES = [
        self::STATUS_ACTIVE,
        self::STATUS_INACTIVE,
    ];

    protected $dateFormat = 'U';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'buyer_id',
        'employee_id',
        'type_id',
        'title',
        'description',
        'priority',
        'status',
        'created_by',
        'last_message_role',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'updated_at',
        'created_at',
        'deleted_at',
    ];

    /**
     * The attributes that should be mapped for DB table.
     *
     * @var array
     */
    protected $mapFields = [
        'buyerId' => 'buyer_id',
        'employeeId' => 'employee_id',
        'typeId' => 'type_id',
        'title' => 'title',
        'description' => 'description',
        'priority' => 'priority',
        'status' => 'status',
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
            $query->orderBy($defaultOrder, 'DESC');
    }

    /**
     * @return HasOne
     */
    public function buyer(): HasOne
    {
        return $this->hasOne(User::class, 'id', 'buyer_id');
    }

    /**
     * @return HasOne
     */
    public function ticketType(): HasOne
    {
        return $this->hasOne(TicketType::class, 'id', 'type_id');
    }

    /**
     * @return HasMany
     */
    public function types(): HasMany
    {
        return $this->hasMany(TicketTypeRelation::class, 'ticket_id');
    }

    /**
     * @return HasMany
     */
    public function history(): HasMany
    {
        return $this->hasMany(TicketHistory::class, 'ticket_id');
    }

    /**
     * @return HasOne
     */
    public function lastHistory(): HasOne
    {
        return $this->hasOne(TicketHistory::class, 'ticket_id')->latest();
    }

    /**
     * @return HasOne
     */
    public function returnTask(): HasOne
    {
        return $this->hasOne(ReturnTask::class, 'ticket_id');
    }

    /**
     * @return HasMany
     */
    public function files(): HasMany
    {
        return $this->hasMany(FileRelation::class, 'model_id', 'id')
            ->where('deleted_at', null)->where('model', FileRelation::MODEL_TICKET);
    }

    /**
     * @return BelongsTo
     */
    public function createdUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * @return BelongsTo
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'employee_id');
    }

    /**
     * @param Builder $query
     * @param string|null $search
     * @param User|null $user
     * @return Builder
     */
    public function scopeBySearch(Builder $query, ?string $search, ?User $user = null): Builder
    {
        if (empty($search)) {
            return $query;
        }

        if ($user && $user->isBuyer()) {
            return $query->where('tickets.id', 'like', '%' . $search . '%');
        }

        return $query->whereHas('buyer.profile', function ($q) use ($search) {
            $q->where('uid', 'like', '%' . $search . '%')
                ->orWhere('email', 'like', '%' . $search . '%')
                ->orWhere('first_name', 'like', '%' . $search . '%')
                ->orWhere('last_name', 'like', '%' . $search . '%')
                ->orWhere(ConstantHelper::getFullNameQuery(), 'like', '%' . $search . '%')
                ->orWhere('business_name', 'like', '%' . $search . '%')
                ->orWhere('tickets.id', 'like', '%' . $search . '%');
        });
    }

    /**
     * @return bool
     */
    public function canBeDeleted(): bool
    {
        if ($this->history()->where('created_by', $this->buyer_id)->count() === 0) {
            return true;
        }
        return false;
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
                    self::STATUS_ACTIVE => 'Active',
                    self::STATUS_INACTIVE => 'Inactive',
                    default => '',
                } . ' ';
            }
        }
        return trim($result);
    }

    /**
     * @param mixed $value
     * @return string
     */
    public static function getPriorityName(mixed $value): string
    {
        $result = '';
        $value = explode(',', $value);

        if (is_array($value)) {
            foreach ($value as $content) {
                $result .= match ((int)$content) {
                    self::PRIORITY_LOW => 'Low',
                    self::PRIORITY_MEDIUM => 'Medium',
                    self::PRIORITY_CRITICAL => 'Critical',
                    default => '',
                } . ' ';
            }
        }
        return trim($result);
    }

    /**
     * @param mixed $value
     * @return string
     */
    public static function getTypeName(mixed $value): string
    {
        $result = '';
        $value = explode(',', $value);
        if (is_array($value)) {
            foreach ($value as $content) {
                $model = TicketType::where('id', (int)$content)->pluck('title')->first();
                if ($model) {
                    $result .= $model . ' ';
                }
            }
        }

        return trim($result);
    }

    /**
     * @param User $user
     * @return int
     */
    public static function getLastMessageRole(User $user): int
    {
        if (in_array($user->role_id, [User::ROLE_ADMIN, User::ROLE_MANAGER])) {
            return self::LAST_MESSAGE_EMPLOYEE;
        }

        return self::LAST_MESSAGE_BUYER;
    }

    /**
     * @param Builder $query
     * @return Builder
     */
    public function scopeWithAll(Builder $query): Builder
    {
        return $query->with([
            'buyer',
            'buyer.profile',
            'employee',
            'employee.profile',
            'createdUser',
            'createdUser.profile',
            'files',
            'files.file',
            'types',
            'types.type',
            'history',
            'ticketType',
            'lastHistory',
            'returnTask',
        ]);
    }
}
