<?php

namespace App\Models\Synchronize;

use EloquentFilter\Filterable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminated\Console\MutexRuntimeException;

/**
 * Class SynchronizeTask
 * @property int $id
 * @property int $model_id
 * @property string $task_type
 * @property string $log
 * @property int $status
 * @property int $created_at
 * @property int $updated_at
 * @package App\Models\SynchronizeTask
 */
class SynchronizeTask extends Model
{
    use HasFactory, Filterable;

    public const TASK_SYNCHRONIZE_ITEM = 1;
    public const TASK_SYNCHRONIZE_INNVOICE = 5;
    public const TASK_SYNCHRONIZE_WAREHOUSE = 6;
    public const TASK_SYNCHRONIZE_RECEIPTS = 10;
    public const TASK_SYNCHRONIZE_RECEIPT_DELETE = 11;

    protected $dateFormat = 'U';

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

    public $failedTotal = 0;
    public $skippedTotal = 0;
    public $deletedTotal = 0;
    public $successTotal = 0;
    public $warningTotal = 0;
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'model_id',
        'log',
        'task_type',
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

    public function prepareEntityLog(
        int $entityId,
        int $entityType,
        int $method = SynchronizeLog::METHOD_CREATING
    ): SynchronizeLog {
        $model = new SynchronizeLog;
        $model->entity_id = $entityId;
        $model->entity_type = $entityType;
        $model->method = $method;
        $model->synchronize_task_id = $this->id;
        return $model;
    }

    /**
     * Mark task as done and store counters
     * @return void
     */
    public function endLog()
    {
        $this->log = json_encode([
            'failedTotal' => $this->failedTotal,
            'skippedTotal' => $this->skippedTotal,
            'deletedTotal' => $this->deletedTotal,
            'successTotal' => $this->successTotal,
            'warningTotal' => $this->warningTotal
        ]);
        $this->status = SynchronizeTask::STATUS_DONE;

        $this->save();
    }

    /**
     * Is needed to check overlapping of sync commands that are running by cron sypervisior and locally
     * since supervisor in on separatte instance we cannot use file mutex
     *
     * $timeout is needed if for some reason command stuckked we need to self-heal syncing
     * @return void
     */
    public static function checkRunning($taskType, $timeout = 600)
    {
        $createdAt = time() - $timeout;
        $exists = SynchronizeTask::where(['task_type' => $taskType])
            ->whereIn('status', [self::STATUS_NEW, self::STATUS_IN_PROCESS])->where('created_at', '>=', $createdAt)
            ->exists();
        if ($exists) {
            throw new MutexRuntimeException();
        }
    }
}
