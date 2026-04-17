<?php

namespace App\Notifications\Api\User;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Helpers\ConstantHelper;
use Illuminate\Support\Facades\Config;

/**
 * Class EmailChange
 */
class EmailChange extends Notification
{
    use Queueable;

    /**
     * The password reset token.
     *
     * @var string
     */
    public $token;

    /**
     * User full name
     *
     * @var string
     */
    public $fullName;

    /**
     * EmailChange constructor.
     *
     * @param $token
     */
    public function __construct($token, $fullName)
    {
        $this->token = $token;
        $this->fullName = $fullName;
    }

    /**
     * Get the notification's channels.
     *
     * @param mixed $notifiable
     *
     * @return array
     */
    public function via($notifiable): array
    {
        return ['mail'];
    }

    /**
     * Build the mail representation of the notification.
     *
     * @param mixed $notifiable
     *
     * @return MailMessage
     */
    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage())
            ->subject(config(ConstantHelper::CONFIG_APP_NAME) . ' - Email Verification')
            ->markdown('emails.email-change', [
                'fullName' => $this->fullName,
                'url' => Config::get('app.frontendDomain').'/user/change-email/'.$this->token,
            ]);
    }
}
