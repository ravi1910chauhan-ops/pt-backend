<?php

namespace App\Models\LogAction;

use App\Models\Auth\User;
use App\Models\CreditCharge\CreditCharge;
use App\Models\Invoice\Invoice;
use App\Models\LogActionBalance\LogActionsBalance;
use App\Models\Payment\Payment;
use App\Models\Receipt\Receipt;
use App\Models\ReturnTask\ReturnTask;
use App\Models\RmaTracking\RmaTrackingNumber;
use App\Models\SavedReply\SavedReply;
use App\Models\Serial\Serial;
use App\Models\TrackingNumber\TrackingNumber;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Http\Request;

/**
 * Class LogAction
 * @property int $id
 * @property string $request_url
 * @property string $request_method
 * @property string $request_body
 * @property string $event_entity_type
 * @property int $event_entity_id
 * @property string $entity_after_request
 * @property string $request_user_id
 * @property string $event_user_id
 * @property string $event_triggered - // TODO - deprecated and can be removed
 * @property int $created_at
 * @method static Builder|self byOrder(string $defaultOrder, string $value, ?string $fieldName)
 * @package App\Models\LogAction
 */
class LogAction extends Model
{
    use HasFactory;

    const UPDATED_AT = null;

    public const ENTITY_TYPE_INVOICE = 'invoice';
    public const ENTITY_TYPE_RECEIPT = 'receipt';
    public const ENTITY_TYPE_TN = 'tn';
    public const ENTITY_TYPE_PAYMENT = 'payment';
    public const ENTITY_TYPE_CREDIT_CHARGE = 'credit-charge';
    public const ENTITY_TYPE_SERIAL = 'serial';
    public const ENTITY_TYPE_RETURN_TASK = 'return-task';
    public const ENTITY_TYPE_SAVED_REPLY = 'saved-reply';
    public const ENTITY_TYPE_RMA = 'rma';

    public static $currentActionId = null;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'request_method',
        'request_url',
        'request_body',
        'event_entity_type',
        'event_entity_id',
        'entity_before_request',
        'entity_after_request',
        'request_user_id',
        'created_at',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'id',
        'created_at',
    ];

    /**
     * @return BelongsTo
     */
    public function requestUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'request_user_id', 'id');
    }

    /**
     * Get the log action balances records associated with the log action.
     */
    public function logActionsBalances()
    {
        return $this->hasMany(LogActionsBalance::class, 'log_action_id');
    }

    /**
     * This function is used to identify to which entity this request is related.
     * It is not accurate because request can be related to for several entites.
     * Assume that we will remove it or replace it with some other more comprehensive solution
     * For now left it for backward compatibility with previous logging structure
     */

    public function getControllerName(Request $request): string
    {
        $controllerName = '';
        $path = $request->getPathInfo();
        if (!empty($path)) {
            $pathData = explode('/', $path);
            if (isset($pathData[3])) {
                $controllerName = $pathData[3];
            }
        }

        return $controllerName;
    }

    /**
     * This function is used to identify to which entity this request is related.
     * It is not accurate because request can be related to for several entites.
     * Assume that we will remove it or replace it with some other more comprehensive solution
     * For now left for backward compatibility with previous logging structure
     */
    public function getEntityIdFromRequest(Request $request): ?int
    {
        $entityId = null;
        // try to take it from query path
        $path = $request->getPathInfo();
        if (!empty($path)) {
            $pathData = explode('/', $path);
            if (isset($pathData[4])) {
                $entityId = intval($pathData[4]);
            }
        }
        // maybe take it from input
        if (empty($entityId)) {
            $entityId = intval($request->input('id'));
        }

        return $entityId;
    }

    /**
     * This function is used to identify to which type(model) this request is related.
     * Assume that we will remove it or replace it with some other more comprehensive solution
     * For now left for backward compatibility with previous logging structure
     */
    public function defineEventEntityType($request): ?string
    {
        $controllerName = $this->getControllerName($request);
        $entityData = $this->getEntityMap($controllerName);
        if (!is_null($entityData)) {
            return $entityData['type'];
        }
        return null;
    }

    /**
     * This function is used to identify to which buyer/user this request is related.
     * It is not accurate because request can be related to several users as well as for several entites.
     * Assume that we will remove it later as well as the getEntityMap method.
     * Left it for backward compatibility with previous logging structure
     */
    public function defineEventUserId($request): ?int
    {
        $userId = null;
        $controllerName = $this->getControllerName($request);
        $entityData = $this->getEntityMap($controllerName);

        if ($entityData) {
            $modelClass = $entityData['model'] ?? null;
            $modelAttribute = $entityData['attribute'] ?? null;

            if ($modelClass && $modelAttribute) {
                if (!empty($this->event_entity_id)) {
                    $model = $modelClass::where('id', $this->event_entity_id)->first();
                    if ($model) {
                        $userId = $model->$modelAttribute;
                    }
                }
            }
        }
        return $userId;
    }

    public function getEntityMap($controllerName)
    {
        $entityData = match ($controllerName) {
            'receipt', 'receiving' => [
                'type' => LogAction::ENTITY_TYPE_RECEIPT,
                'model' => Receipt::class,
                'attribute' => 'buyer_id',
            ],
            'serial' => [
                'type' => LogAction::ENTITY_TYPE_SERIAL,
                'model' => Serial::class,
            ],
            'invoice' => [
                'type' => LogAction::ENTITY_TYPE_INVOICE,
                'model' => Invoice::class,
                'attribute' => 'buyer_id',
            ],
            'credits-and-charges' => [
                'type' => LogAction::ENTITY_TYPE_CREDIT_CHARGE,
                'model' => CreditCharge::class,
                'attribute' => 'buyer_id',
            ],
            'tracking-number' => [
                'type' => LogAction::ENTITY_TYPE_TN,
                'model' => TrackingNumber::class,
                'attribute' => 'buyer_id',
            ],
            'payment' => [
                'type' => LogAction::ENTITY_TYPE_PAYMENT,
                'model' => Payment::class,
                'attribute' => 'user_id',
            ],
            'return-task' => [
                'type' => LogAction::ENTITY_TYPE_RETURN_TASK,
                'model' => ReturnTask::class,
            ],
            'saved-reply' => [
                'type' => LogAction::ENTITY_TYPE_SAVED_REPLY,
                'model' => SavedReply::class,
            ],
            'rma' => [
                'type' => LogAction::ENTITY_TYPE_RMA,
                'model' => RmaTrackingNumber::class,
            ],
            default => null
        };

        return $entityData;
    }

    public function logSellerCloud($order, $invoice)
    {
        try {
            $model = new LogAction();
            $model->request_method = 'GET';
            $model->request_url = config('sellercloud')['apiUrl'];
            $model->request_body = json_encode($order);
            $model->event_entity_id = $invoice->id;
            $model->event_user_id = $invoice->buyer_id;
            $model->event_entity_type = LogAction::ENTITY_TYPE_INVOICE;
            $model->save();
            LogAction::$currentActionId = $model->id;
        } catch (\Throwable $e) {
            // if prod env then save exception to Sentry. Otherwise, rethrow it
            if (app()->environment(['production', 'live'])) {
                \Sentry\captureException($e);
            } else {
                throw $e;
            }
        }
    }
}
