<?php

namespace App\Models\LogActionBalance;

use App\Models\Auth\User;
use App\Models\LogAction\LogAction;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class LogActionsBalance
 * @property int $id
 * @property string $user_id
 * @property string $balance_before
 * @property string $balance_after
 * @property int $created_at
 */
class LogActionsBalance extends Model
{
    use HasFactory;

    const UPDATED_AT = null;

    public static function log(int $userId, mixed $balanceBefore, float $balance)
    {
        try {
            /** @var LogActionsBalance $logActionBalance */
            $logActionBalance = new LogActionsBalance();
            $logActionBalance->user_id = $userId;
            $logActionBalance->balance_before = $balanceBefore;
            $logActionBalance->balance_after = $balance;

            // this $currentActionId is used to be able to attach user balance change to this request
            // see LogActions middleware
            // we can think about better soltion later.
            $logActionBalance->log_action_id = LogAction::$currentActionId;
            $logActionBalance->save();
        } catch (\Throwable $e) {
            // exeption in logging should not stop execution of main programa
            // if prod env then save exception to Sentry. Otherwise, rethrow it
            if (app()->environment(['production', 'live'])) {
                \Sentry\captureException($e);
            } else {
                throw $e;
            }
        }
    }

    /**
     * @return BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
