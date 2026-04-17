<?php

namespace App\Notifications\Api\User;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Config;
use App\Helpers\ConstantHelper;

/**
 * Class PasswordSet.
 */
class PasswordSet extends Notification
{
    use Queueable;

    /**
     * Support email address.
     *
     * @var string
     */
    public $supportEmail;

    /**
     * PasswordSet constructor.
     *
     * @param $token
     */
    public function __construct(?string $supportEmail = null)
    {
        $this->supportEmail = $supportEmail ?? Config::get('app.supportEmail');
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
            ->subject(config(ConstantHelper::CONFIG_APP_NAME) . ' - Password change')
            ->markdown('emails.password-set', [
                'fullName' => $notifiable->fullName(),
                'supportEmail' => $this->supportEmail,
            ]);
    }
}
