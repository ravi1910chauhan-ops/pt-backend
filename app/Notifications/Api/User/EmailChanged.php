<?php

namespace App\Notifications\Api\User;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Helpers\ConstantHelper;
use Illuminate\Support\Facades\Config;

/**
 * Class EmailChanged
 */
class EmailChanged extends Notification
{
    use Queueable;

    /**
     * User new email
     * @var string
     */
    public string $newEmail;

    /**
     * Support Email
     * @var mixed
     */
    public mixed $supportEmail;

    /**
     * EmailChanged constructor.
     *
     * @param $token
     */
    public function __construct($newEmail, ?string $supportEmail = null)
    {
        $this->newEmail = $newEmail;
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
            ->subject(config(ConstantHelper::CONFIG_APP_NAME) . ' - Email Change')
            ->markdown('emails.email-changed', [
                'fullName' => $notifiable->fullName(),
                'newEmail' => $this->newEmail,
                'supportEmail' => $this->supportEmail,
            ]);
    }
}
