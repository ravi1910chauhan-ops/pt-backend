<?php

namespace App\Notifications\Api\User;

use App\Models\Auth\User;
use App\Models\Ticket\Ticket;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Helpers\ConstantHelper;
use Illuminate\Support\Facades\Config;

/**
 * Class TicketCreated
 */
class NewTicketMessage extends Notification
{
    use Queueable;

    public Ticket $ticket;

    /**
     * TicketCreated constructor.
     *
     * @param Ticket $ticket
     */
    public function __construct(Ticket $ticket)
    {
        $this->ticket = $ticket;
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
            ->subject('Your ticket at ' . config(ConstantHelper::CONFIG_APP_NAME) . ' has a new message.')
            ->markdown('emails.new-ticket-message', [
                'fullName' => $notifiable->fullName(),
                'ticketId' => $this->ticket->id,
                'ticketTitle' => $this->ticket->title,
                'url' => Config::get('app.frontendDomain') . '/tickets/' . $this->ticket->id,
            ]);
    }
}
