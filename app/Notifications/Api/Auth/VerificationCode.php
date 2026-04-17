<?php

namespace App\Notifications\Api\Auth;

use App\Models\Auth\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Helpers\ConstantHelper;

/**
 * Class VerificationCode
 */
class VerificationCode extends Notification
{
    use Queueable;

    /**
     * Device verification token.
     *
     * @var string
     */
    public $code;

    /**
     * @var User
     */
    public $user;

    public function __construct(User $user, int $code)
    {
        $this->user = $user;
        $this->code = $code;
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
            ->subject(config(ConstantHelper::CONFIG_APP_NAME) . ' - New device verification')
            ->markdown('emails.verification-code', [
                'fullName' => $this->user->profile->first_name . ' ' . $this->user->profile->last_name,
                'code' => $this->code,
            ]);
    }
}
