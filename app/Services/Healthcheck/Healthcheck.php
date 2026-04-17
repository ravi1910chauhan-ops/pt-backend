<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Services\Healthcheck;

use App\Models\Backup\BackupTask;
use App\Notifications\Base\BaseNotification;
use App\Models\Auth\User;
use App\Helpers\ConstantHelper;
use App\Models\Notification\NotificationHealthcheck;
use App\Models\Synchronize\SynchronizeTask;
use App\Services\Sms\SmsService;
use Illuminate\Support\Arr;
use Exception;
use App\Services\TrackingMore\TrackingMore;

class Healthcheck
{
    public const CHECK_BACKUP_FROM = 11; //from 11 AM;
    
    private $healthcheckEmails = [];
    private $subject;
    private $beginOfDay;
    private $endOfDay;
    private $healthcheckMinTwilioBalance;
    private $healthcheckMinTrackingmoreRequests;
    
    private $checkList = [
        'checkBackup',
        'checkSynchronization',
        'checkTwilioAccount',
        'checkTrackingMoreAccount'
    ];
    
    /**
       Healthcheck constructor.
     * @param array $config
     */
    public function __construct()
    {
        $healthcheckEmails = Config('app.healthcheckEmails');
        $this->healthcheckEmails = explode(';', $healthcheckEmails);
        $this->subject = 'Healthchek notification '.config(ConstantHelper::CONFIG_APP_NAME);
        $this->beginOfDay = strtotime('today', time());
        $this->endOfDay = strtotime('tomorrow', $this->beginOfDay) - 1;
        $this->healthcheckMinTwilioBalance = Config('app.healthcheckMinTwilioBalance');
        $this->healthcheckMinTrackingmoreRequests = Config('app.healthcheckMinTrackingmoreRequests');
    }
    
    /**
     * @param array $emails
     * @return void
     */
    public function setEmails(array $emails): void
    {
        $this->healthcheckEmails = $emails;
    }
    
    /**
     * @return bool
     */
    public function checkProcess(): bool
    {
        foreach ($this->checkList as $checkName) {
            try {
                $this->{$checkName}();
            } catch (Exception $ex) {
                continue;
            }
        }
        
        return true;
    }
    
    /**
     * @return bool
     */
    public function checkBackup(): bool
    {
        $hours = (int)date('H', time());
        if ($hours >= self::CHECK_BACKUP_FROM) {
            $model = BackupTask::whereBetween('created_at', [$this->beginOfDay, $this->endOfDay])
                ->where('task_type', BackupTask::TASK_BACKUP)->first();
            $notificationHealthcheckOff = NotificationHealthcheck::
                where('type', NotificationHealthcheck::NOTIFICATION_BACKUP_OFF)
                ->latest()->first();
            if (!$model && !$notificationHealthcheckOff) {
                $this->notify('emails.notifications.backup-is-off', $this->subject);
                NotificationHealthcheck::create([
                    'type' => NotificationHealthcheck::NOTIFICATION_BACKUP_OFF,
                    'off_is_sent' => true,
                    'on_is_sent' => false,
                ]);
            }
            if ($model && $notificationHealthcheckOff && !$notificationHealthcheckOff->on_is_sent) {
                $this->notify('emails.notifications.backup-is-on', $this->subject);
                $notificationHealthcheckOff->update(['on_is_sent' => true]);
            }
        }
        return true;
    }
    
    /**
     * @return bool
     */
    public function checkSynchronization(): bool
    {
        $model = SynchronizeTask::whereBetween('created_at', [strtotime('-1 hour', time()), $this->endOfDay])
            ->first();
        $notificationHealthcheckOff = NotificationHealthcheck::
            where('type', NotificationHealthcheck::NOTIFICATION_SC_SYNCHRONIZATION_OFF)
            ->latest()->first();
        if (!$model && !$notificationHealthcheckOff) {
            $this->notify('emails.notifications.synchronization-is-off', $this->subject);
            NotificationHealthcheck::create([
                'type' => NotificationHealthcheck::NOTIFICATION_SC_SYNCHRONIZATION_OFF,
                'off_is_sent' => true,
                'on_is_sent' => false,
            ]);
        }
        if ($model && $notificationHealthcheckOff && !$notificationHealthcheckOff->on_is_sent) {
            $this->notify('emails.notifications.synchronization-is-on', $this->subject);
            $notificationHealthcheckOff->update(['on_is_sent' => true]);
        }
        return true;
    }
    
    /**
     * @return bool
     */
    public function checkTwilioAccount(): bool
    {
        $notificationHealthcheckOff = NotificationHealthcheck::
            where('type', NotificationHealthcheck::NOTIFICATION_TWILIO_OFF)
            ->latest()->first();
        
        $service = new SmsService;
        $endpoint = 'https://api.twilio.com/2010-04-01/Accounts/' . $service->accountSid . '/Balance.json';
        $response = $service->client->request('get', $endpoint);
        if ($response) {
            $balance = Arr::get($response->getContent(), 'balance');
            $balance = round((float)$balance, 2);
            if ($balance <= $this->healthcheckMinTwilioBalance && !$notificationHealthcheckOff) {
                $this->notify('emails.notifications.twilio-is-off', $this->subject, ['balance' => $balance]);
                NotificationHealthcheck::create([
                    'type' => NotificationHealthcheck::NOTIFICATION_TWILIO_OFF,
                    'off_is_sent' => true,
                    'on_is_sent' => false,
                ]);
            }
            if ($balance > $this->healthcheckMinTwilioBalance &&
                    $notificationHealthcheckOff && !$notificationHealthcheckOff->on_is_sent) {
                $this->notify('emails.notifications.twilio-is-on', $this->subject, ['balance' => $balance]);
                $notificationHealthcheckOff->update(['on_is_sent' => true]);
            }
        }

        return true;
    }
    
    /**
     * @return bool
     */
    public function checkTrackingMoreAccount(): bool
    {
        $notificationHealthcheckOff = NotificationHealthcheck::
            where('type', NotificationHealthcheck::NOTIFICATION_TRACKINGMORE_OFF)
            ->latest()->first();
        
        $trackingMore = new TrackingMore(config('tracking'));
        $data = $trackingMore->getAccountData();
        if ($data) {
            $total = Arr::get($data, 'plan.consume_total');
            if ($total >= $this->healthcheckMinTrackingmoreRequests && !$notificationHealthcheckOff) {
                $this->notify('emails.notifications.trackingmore-is-off', $this->subject, ['limit' => $total]);
                NotificationHealthcheck::create([
                    'type' => NotificationHealthcheck::NOTIFICATION_TRACKINGMORE_OFF,
                    'off_is_sent' => true,
                    'on_is_sent' => true,
                ]);
            }
        }

        return true;
    }
    
    /**
     * @param string $template
     * @param string $subject
     * @param array $params
     * @return bool
     */
    public function notify(string $template, string $subject, array $params = []): bool
    {
        $params = array_merge(
            $params,
            [
                'appEnv' => Config('app.env'),
                'appUrl' => Config('app.url')
            ]
        );
        foreach ($this->healthcheckEmails as $email) {
            $notification = new BaseNotification(
                $template,
                $subject,
                $params
            );
            $user = new User;
            $user->email = $email;
            $user->notify($notification);
        }
        return true;
    }
}
