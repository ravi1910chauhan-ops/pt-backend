<?php

namespace App\Models\CreditCharge;

use App\Helpers\ConstantHelper;
use App\Models\Auth\User;
use EloquentFilter\Filterable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class CreditCharge
 * @property int $id
 * @property int $buyer_id
 * @property int $type
 * @property double $amount
 * @property int $created_by
 * @property string $notes
 * @property int $due_date
 * @property int $created_at
 * @property int $updated_at
 * @package App\Models\CreditCharge
 */
class CreditCharge extends Model
{
    use HasFactory, Filterable;

    public const TYPE_CREDIT = 1;
    public const TYPE_CHARGE = 2;

    public static array $types = [
        self::TYPE_CREDIT,
        self::TYPE_CHARGE,
    ];

    protected $dateFormat = 'U';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'buyer_id',
        'type',
        'created_by',
        'amount',
        'notes',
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
    public function createdUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * @return BelongsTo
     */
    public function buyer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'buyer_id');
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

        $fullNameSearch = ConstantHelper::getFullNameQuery();
        return $query->whereHas('buyer.profile', function ($q) use ($search, $fullNameSearch) {
            $q->where('uid', 'like', '%' . $search . '%')
                ->orWhere('email', 'like', '%' . $search . '%')
                ->orWhere('first_name', 'like', '%' . $search . '%')
                ->orWhere('last_name', 'like', '%' . $search . '%')
                ->orWhere($fullNameSearch, 'like', '%' . $search . '%')
                ->orWhere('business_name', 'like', '%' . $search . '%');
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

    /**
     * @param Builder $query
     * @return Builder
     */
    public function scopeWithAll(Builder $query): Builder
    {
        return $query->with([
            'buyer',
            'buyer.profile',
            'createdUser',
            'createdUser.profile',
        ]);
    }
}
