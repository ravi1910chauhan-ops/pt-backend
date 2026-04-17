<?php

namespace App\Models\Notification;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use \EloquentFilter\Filterable;
    
/**
 * Class HealthcheckNotification
 * @property int $id
 * @property int $type
 * @property int $off_is_sent
 * @property int $on_is_sent
 * @property int $created_at
 * @property int $updated_at0
 * @package App\Models\HealthcheckNotification
 */
class NotificationHealthcheck extends Model
{
    use HasFactory, Filterable;
    
    public const NOTIFICATION_BACKUP_OFF = 1;
    public const NOTIFICATION_SC_SYNCHRONIZATION_OFF = 2;
    public const NOTIFICATION_TWILIO_OFF = 3;
    public const NOTIFICATION_TRACKINGMORE_OFF = 4;

    protected $dateFormat = 'U';
    
    protected $table = 'notifications_healthcheck';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'type',
        'off_is_sent',
        'on_is_sent',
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
}
