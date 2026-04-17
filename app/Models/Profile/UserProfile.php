<?php

namespace App\Models\Profile;

use App\Models\Auth\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class UserProfile
 * @property int $id
 * @property int $user_id
 * @property string $logo
 * @property string $company_name
 * @property string $first_name
 * @property string $last_name
 * @property string $business_name
 * @property Carbon $date_of_birth
 * @property string $social_security
 * @property string $address
 * @property string $address2
 * @property string $apt
 * @property string $city
 * @property string $state
 * @property string $zip
 * @property string $country
 * @property string $cell_phone
 * @property string $work_phone
 * @property string $referral_source
 * @property int $reason_for_join
 * @property integer $notifications_receiving
 * @property float $latitude
 * @property float $longitude
 * @property int $email_verified_at
 * @package App\Models\Profile
 */
class UserProfile extends Model
{
    use HasFactory;

    public const COUNTRY_USA = 'US';
    public const CANADA = 'CA';
    public const AUSTRIA = 'AT';
    public const UNITED_KINGDOM = 'GB';
    public const FRANCE = 'FR';
    public const JAPAN = 'JP';
    public const NETHERLANDS = 'NL';
    public const ISRAEL = 'IL';
    public const URUGUAY = 'UY';
    public const SINGAPORE = 'SG';
    public const CHINA = 'CN';
    public const TAIWAN = 'TW';
    public const INDIA = 'IN';
    public const SAUDI_ARABIA = 'SA';
    public const HONG_KONG = 'HK';
    public const BRAZIL = 'BR';
    public const PAKISTAN = 'PK';
    public const MEXICO = 'MX';
    public const NIGERIA = 'NG';
    public const JORDAN = 'JO';

    protected $dateFormat = 'U';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'user_id',
        'first_name',
        'last_name',
        'business_name',
        'date_of_birth',
        'social_security',
        'address',
        'address2',
        'apt',
        'country',
        'city',
        'state',
        'zip',
        'cell_phone',
        'work_phone',
        'wholesaler',
        'notifications_receiving',
        'referral_source',
        'reason_for_join',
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

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
