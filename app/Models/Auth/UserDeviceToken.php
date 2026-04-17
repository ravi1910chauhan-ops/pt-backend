<?php

namespace App\Models\Auth;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Services\Auth\DeviceTokenService;
use App\Models\Auth\User;

/**
 * Class UserDeviceToken
 * @property int $id
 * @property int $user_id
 * @property string $device_info
 * @property int $expires_at
 * @property int $created_at
 * @method static Builder|self notExpire()
 * @method static Builder|self byDevice(User $user)
 * @property  User $user
 * @package App\Models\Auth
 */
class UserDeviceToken extends Model
{
    use HasFactory;

    protected $dateFormat = 'U';

    protected $fillable = [
        'expires_at',
        'user_id',
        'device_info',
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
    protected $table = 'user_device_tokens';

    /**
     * @param Builder $query
     * @return Builder
     */
    public function scopeNotExpire(Builder $query): Builder
    {
        return $query->where('expires_at', '>', time());
    }
    
    /**
     * @param Builder $query
     * @param User $user
     * @return Builder
     */
    public function scopeByDevice(Builder $query, User $user): Builder
    {
        return $query->where('device_info', '=', DeviceTokenService::getDeviceInfo())
            ->where('user_id', '=', $user->id);
    }
    
    /**
     * @param Builder $query
     * @param User $user
     * @return Builder
     */
    public function scopeByUser(Builder $query, User $user): Builder
    {
        return $query->where('user_id', '=', $user->id);
    }
}
