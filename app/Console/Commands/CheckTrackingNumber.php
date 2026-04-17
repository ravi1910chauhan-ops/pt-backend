<?php
namespace App\Console\Commands;

use App\Services\TrackingMore\TrackingMore;
use App\Services\TrackingNumber\CheckTrackingNumberService;
use Illuminate\Console\Command;
use App\Services\Queue\SqsService;
use App\Models\TrackingNumber\TrackingNumber;
use Aws\Exception\AwsException;

class CheckTrackingNumber extends Command
{
    protected $name = 'tracking:check';

    protected $description = 'Check tracking numbers';

    protected $signature = 'tracking:check';

    /**
     * Seconds to sleep
     */
    private const MAX_QUEUE_CHECK_TIMEOUT = 10;

    /**
     * Every N minutes drop process
     */
    private const TIME_LIMIT = 600;

    /**
     * @param int $time
     * @return bool
     */
    public function checkRuntime(int $time): bool
    {
        $difference = time() - $time;
        if ($difference > self::TIME_LIMIT) {
            return true;
        }
        return false;
    }

    /**
     * @return int
     */
    public function handle(TrackingMore $trackingMore): int
    {
        $time = time();
        while (true) {
            try {
                $service = new SqsService(config('sqs'));
                $message = $service->readMessage();
                if (isset($message['Body'])) {
                    echo 'Check tracking number '.date('Y-m-d H:i:s').PHP_EOL;
                    $model = TrackingNumber::where('id', $message['Body'])->first();
                    if ($model) {
                        CheckTrackingNumberService::checkNumber($model, $trackingMore);
                        echo 'Tracking number validated '.date('Y-m-d H:i:s').PHP_EOL;
                        $model->verified_in_service = true;
                        $model->save();
                    }
                    echo 'Delete message: '.strval($message['Body']).' '.date('Y-m-d H:i:s').PHP_EOL;
                    $service->deleteMessage($message);
                }
            } catch (AwsException $e) {
                continue;
            }
            if ($this->checkRuntime($time)) {
                return self::FAILURE;
            }
            sleep(self::MAX_QUEUE_CHECK_TIMEOUT);
        }

        return self::SUCCESS;
    }
}
