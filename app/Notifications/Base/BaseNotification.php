<?php

namespace App\Notifications\Base;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Class BaseNotification
 */
class BaseNotification extends Notification
{
    use Queueable;

    /**
     * Email template.
     *
     * @var string
     */
    public $template;
    
    /**
     * Email subject.
     *
     * @var string
     */
    public $subject;
    
    /**
     * Template params.
     *
     * @var string
     */
    public $params;

    /**
     * @param string $template
     * @param string $subject
     * @param array $params
     */
    public function __construct(string $template, string $subject, array $params = [])
    {
        $this->template = $template;
        $this->subject = $subject;
        $this->params = $params;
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
            ->subject($this->subject)
            ->markdown($this->template, $this->params);
    }
}
