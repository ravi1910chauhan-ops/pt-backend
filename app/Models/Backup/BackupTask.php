<?php

namespace App\Models\Backup;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use \EloquentFilter\Filterable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\App;
use App\Models\Auth\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class BackupTask
 * @property int $id
 * @property string $task_type
 * @property int $created_by
 * @property int $db_file_size
 * @property string $db_file_name
 * @property int $db_migrations
 * @property int $status
 * @property int $created_at
 * @property int $updated_at
 * @package App\Models\BackupTask
 */
class BackupTask extends Model
{
    use HasFactory, Filterable;
    
    public const TASK_BACKUP = 'backup';
    public const TASK_RESTORE = 'restore';

    protected $dateFormat = 'U';
    
    protected $connection = 'meintanance';

    public const STATUS_NEW = 0;
    public const STATUS_IN_PROCESS = 1;
    public const STATUS_ERROR = 2;
    public const STATUS_DONE = 3;
    public const STATUS_CANCELLED = 4;
    
    public static array $statuses = [
        self::STATUS_NEW,
        self::STATUS_IN_PROCESS,
        self::STATUS_ERROR,
        self::STATUS_DONE,
        self::STATUS_CANCELLED,
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'task_type',
        'created_by',
        'db_file_size',
        'db_file_name',
        'db_migrations',
        'status',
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
    
    public function __construct(array $attributes = [])
    {
        $this->connection = App::runningUnitTests() ? 'sqlite' : Config('app.maintanceConnection');
        parent::__construct($attributes);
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
     * @return string
     */
    public function getName(): string
    {
        return 'pointsmaker.com_'.date('Y-m-d_H-i-s', $this->created_at->timestamp);
    }
    
    /**
     * @return string
     */
    public function getDbFileSize(): string
    {
        return round($this->db_file_size/1024, 2).' MB';
    }
}
