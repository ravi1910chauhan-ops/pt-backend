<?php

namespace App\Notifications\Api\Auth;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Config;
use App\Helpers\ConstantHelper;

/**
 * Class UserNeedsPasswordReset.
 */
class RecoveryPassword extends Notification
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
            ->subject(
                config(ConstantHelper::CONFIG_APP_NAME) . ' - ' . __('strings.emails.auth.password_reset_subject')
            )
            ->markdown('emails.recovery-password', [
                'fullName' => $notifiable->fullName(),
                'url' => Config::get('app.frontendDomain') . '/auth/reset-password/' . $this->token
            ]);
    }
}
