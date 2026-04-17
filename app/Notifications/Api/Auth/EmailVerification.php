<?php

namespace App\Notifications\Api\Auth;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Helpers\ConstantHelper;
use Illuminate\Support\Facades\Config;

/**
 * Class EmailVerification
 */
class EmailVerification extends Notification
{
    use Queueable;

    /**
     * The password reset token.
     *
     * @var string
     */
    public $token;

    /**
     * UserNeedsPasswordReset constructor.
     *
     * @param $token
     */
    public function __construct($token)
    {
        $this->token = $token;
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
            ->subject(config(ConstantHelper::CONFIG_APP_NAME) . ' - Finish your registration')
            ->markdown('emails.email-verification', [
                'fullName' => $notifiable->fullName(),
                'url' => Config::get('app.frontendDomain').'/auth/email-verification/'.$this->token,
                'appName' => config(ConstantHelper::CONFIG_APP_NAME),
                'appUrl' => Config::get('app.notificationsAppDomain'),
            ]);
    }
}
