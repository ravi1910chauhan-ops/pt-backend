<?php

namespace App\Notifications\Api\User;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Helpers\ConstantHelper;
use Illuminate\Support\Facades\Config;

/**
 * Class WelcomeEmail
 */
class WelcomeEmail extends Notification
{
    use Queueable;

    /**
     * Info Email
     * @var mixed
     */
    public mixed $infoEmail;

    /**
     * @param string|null $infoEmail
     */
    public function __construct(?string $infoEmail = null)
    {
        $this->infoEmail = $infoEmail ?? Config::get('app.infoEmail');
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
            ->subject(config(ConstantHelper::CONFIG_APP_NAME) . ' - Account is active')
            ->markdown('emails.welcome-email', [
                'fullName' => $notifiable->fullName(),
                'appUrl' => Config::get('app.notificationsAppDomain'),
                'infoEmail' => Config::get('app.infoEmail'),
            ]);
    }
}
