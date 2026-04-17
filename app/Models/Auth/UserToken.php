<?php

namespace App\Models\Auth;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class UserToken
 * @property int $id
 * @property int $user_id
 * @property string $token
 * @property string $data
 * @property int $expires_at
 * @property int $created_at
 * @property string $action
 * @method static Builder|self notExpire()
 * @method static Builder|self byVerificationCode(User $user, string $code)
 * @method static Builder|self byPhoneVerificationCode(User $user, string $code)
 * @method static Builder|self byEmailVerificationCode(User $user)
 * @method static Builder|self byUserPasswordToken(User $user)
 * @method static Builder|self byTokenAndAction(string $token, string $action)
 * @method static Builder|self byId()
 * @method static Builder|self byAccountVerificationCode($user)
 * @property  User $user
 * @package App\Models\Auth
 */
class UserToken extends Model
{
    use HasFactory;

    protected $dateFormat = 'U';

    public const ACTION_EMAIL_VERIFICATION = 'email-verification';
    public const ACTION_VERIFICATION_CODE = 'verification-code';
    public const ACTION_PHONE_VERIFICATION_CODE = 'phone-verification-code';
    public const ACTION_CHANGE_PASSWORD = 'change-password';
    public const ACTION_ACCOUNT_CREATION_VERIFICATION = 'account-creation-verification';
    public const ACTION_CHANGE_EMAIL = 'change-email';

    public const VERIFICATION_CODE_BY_PHONE = 1;
    public const VERIFICATION_CODE_BY_EMAIL = 2;

    protected $fillable = [
        'expires_at',
        'user_id',
        'data',
        'token',
        'action'
    ];

    /**
     * @return mixed
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 'user_tokens';

    public function scopeNotExpire(Builder $query): Builder
    {
        return $query->where('expires_at', '>', time());
    }

    /**
     * @param Builder $query
     * @param User $user
     * @param string $code
     *
     * @return Builder
     */
    public function scopeByVerificationCode(Builder $query, User $user, string $code): Builder
    {
        return $query->where('user_id', $user->id)->where('token', $code)->where(
            'action',
            self::ACTION_VERIFICATION_CODE
        );
    }

    /**
     * @param Builder $query
     * @param User $user
     * @param string $code
     *
     * @return Builder
     */
    public function scopeByPhoneVerificationCode(Builder $query, User $user, string $code): Builder
    {
        return $query->where('user_id', $user->id)->where('token', $code)->where(
            'action',
            self::ACTION_PHONE_VERIFICATION_CODE
        );
    }

    /**
     * @param Builder $query
     * @param User $user
     *
     * @return Builder
     */
    public function scopeByEmailVerificationCode(Builder $query, User $user): Builder
    {
        return $query->where('user_id', $user->id)
            ->where('action', self::ACTION_EMAIL_VERIFICATION);
    }

    /**
     * @param Builder $query
     * @param User $user
     *
     * @return Builder
     */
    public function scopeByUserPasswordToken(Builder $query, User $user): Builder
    {
        return $query->where('user_id', $user->id)
            ->whereIn(
                'action',
                [
                    self::ACTION_CHANGE_PASSWORD,
                    self::ACTION_ACCOUNT_CREATION_VERIFICATION
                ]
            );
    }

    /**
     * @param Builder $query
     * @param string $token
     * @param string $action
     *
     * @return Builder
     */
    public function scopeByTokenAndAction(Builder $query, string $token, string $action): Builder
    {
        return $query->where('action', $action)
            ->where('token', $token);
    }

    /**
     * @param Builder $query
     * @param User $user
     *
     * @return Builder
     */
    public function scopeByAccountVerificationCode(Builder $query, User $user): Builder
    {
        return $query->where('user_id', $user->id)
            ->where('action', self::ACTION_ACCOUNT_CREATION_VERIFICATION);
    }
}
