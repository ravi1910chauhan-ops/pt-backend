<?php

namespace App\Models\Synchronize;

use EloquentFilter\Filterable;
use GuzzleHttp\Psr7\Uri;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Client\Response;
use Illuminate\Http\Request;

/**
 * Class SynchronizeLog
 * @property int $id
 * @property int $synchronize_task_id
 * @property int $status
 * @property int $entity_id
 * @property int $entity_type
 * @property int $method
 * @property int $sync
 * @property string $info - error messages or warnings list
 * @property string $stack_trace - error stack trace
 * @property string $api_data - list of sellercloud requests and responses
 * @property int $created_at
 * @property int $updated_at
 * @package App\Models\SynchronizeLog
 */
class SynchronizeLog extends Model
{
    use HasFactory, Filterable;

    public const ENTITY_TYPE_ITEM = 1;
    public const ENTITY_TYPE_RECEIPT = 2;
    public const ENTITY_TYPE_INVOICE = 3;
    public const ENTITY_TYPE_WAREHOUSE = 4;

    public const STATUS_ERROR = 0;
    public const STATUS_SUCCESS = 1;
    public const STATUS_WARNING = 2;

    public static array $statuses = [
        self::STATUS_ERROR,
        self::STATUS_SUCCESS,
        self::STATUS_WARNING,
    ];

    public static array $entityTypes = [
        self::ENTITY_TYPE_ITEM,
        self::ENTITY_TYPE_RECEIPT,
        self::ENTITY_TYPE_INVOICE,
        self::ENTITY_TYPE_WAREHOUSE,
    ];


    protected $dateFormat = 'U';

    public const METHOD_CREATING = 1;
    public const METHOD_DELETING = 2;

    public $addLog = true;
    public $infoData = [];
    public $apiData = [];

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'entity_id',
        'status',
        'entity_type',
        'method',
        'info',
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

    public function addWarning($info)
    {
        $this->status = self::STATUS_SUCCESS; // change to warning
        $this->infoData['warnings'][] = $info;
    }

    public function addError($info)
    {
        $this->status = self::STATUS_ERROR;
        $this->infoData['errors'][] = $info;
    }

    public function saveLog()
    {
        $this->info = json_encode($this->infoData);
        $this->api_data = json_encode($this->apiData);

        if ($this->hasWarning()) {
            $this->status = self::STATUS_WARNING;
        } elseif ($this->hasErrors()) {
            $this->status = self::STATUS_ERROR;
        } else {
            $this->status = self::STATUS_SUCCESS;
        }

        $this->save();
    }

    public function hasWarning(): bool
    {
        return !empty($this->infoData['warnings']);
    }

    public function hasErrors(): bool
    {
        return !empty($this->infoData['errors']);
    }

    public function logApiData(Response $response, $overrideResponse = null)
    {
        $data = [];

        /** @var Request $request */
        if (!empty($response->transferStats)) {
            $request = $response->transferStats->getRequest();
            if (!empty($request)) {
                /** @var Uri $uri */
                $uri = $request->getUri();

                $bodyContents = '';
                $body = $request->getBody();
                if (!empty($body)) {
                    $body->rewind();
                    $bodyContents = $body->getContents();
                }

                $data['method'] = $request->getMethod();
                $data['url'] = $uri->getPath() . '?' . $uri->getQuery();
                $data['request'] = $bodyContents;
            }
        }

        if (!is_null($overrideResponse)) {
            $data['response'] = json_encode(['responseSlice' => $overrideResponse]);
        } else {
            $data['response'] = $response->body();
        }
        $data['status'] = $response->status();

        $this->apiData[] = $data;
    }
    public function getEntityTypeName(int $type): string
    {
        return match ($type) {
            self::ENTITY_TYPE_ITEM => 'Item',
            self::ENTITY_TYPE_RECEIPT => 'Receipt',
            self::ENTITY_TYPE_INVOICE => 'Invoice',
            self::ENTITY_TYPE_WAREHOUSE => 'Warehouse',
            default => '',
        };
    }
    public function getStatusName(int $status): string
    {
        return match ($status) {
            self::STATUS_SUCCESS => 'Success',
            self::STATUS_ERROR => 'Error',
            self::STATUS_WARNING => 'Warning',
            default => '',
        };
    }

    public function getMethodName(int $status): string
    {
        return match ($status) {
            self::METHOD_DELETING => 'Deleting',
            self::METHOD_CREATING => 'Creating/Updating',
            default => '',
        };
    }
}
