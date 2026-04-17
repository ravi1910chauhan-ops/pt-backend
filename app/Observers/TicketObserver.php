<?php

namespace App\Observers;

use App\Models\Auth\User;
use App\Models\Ticket\Ticket;
use App\Notifications\Api\User\TicketCreated;
use Exception;

class TicketObserver
{
    /**
     * Handle events after all transactions are committed.
     *
     * @var bool
     */
    public bool $afterCommit = true;

    public function __construct()
    {
        if (Config('app.env') === 'testing') {
            $this->afterCommit = false;
        }
    }

    /**
     * Handle the Ticket "created" event.
     *
     * @param Ticket $ticket
     * @return void
     */
    public function created(Ticket $ticket)
    {
        if ($ticket->createdUser && ($ticket->createdUser->isAdmin() || $ticket->createdUser->isManager())) {
            $this->sendBuyerNotification($ticket);
        }
        $this->updateTicket($ticket);
    }

    /**
     * Handle the Ticket "updated" event.
     *
     * @param Ticket $ticket
     * @return void
     */
    public function updated(Ticket $ticket)
    {
        if ($ticket->wasChanged('buyer_id')) {
            if ($ticket->history()->withTrashed()->where('created_by', $ticket->buyer_id)->count() === 0) {
                $this->sendBuyerNotification($ticket);
            }
            $ticket->status = Ticket::STATUS_ACTIVE;
        }

        if ($ticket->wasChanged('employee_id')) {
            $ticket->status = Ticket::STATUS_ACTIVE;
        }
        $ticket->unsetEventDispatcher();
        $ticket->save();
        $this->updateTicket($ticket);
    }

    /**
     * @param Ticket $ticket
     * @return mixed
     */
    protected function updateTicket(Ticket $ticket): mixed
    {
        try {
            if ($ticket->ticketType) {
                $ticket->ticketType->is_used = true;
                $ticket->unsetEventDispatcher();
                $ticket->ticketType->save();
            }
            return true;
        } catch (Exception $ex) {
            return null;
        }
        return null;
    }

    /**
     * @param Ticket $ticket
     * @return void
     */
    protected function sendBuyerNotification(Ticket $ticket): void
    {
        if ($ticket->buyer && $ticket->buyer->profile) {
            /** @var User $buyer */
            $buyer = $ticket->buyer;
            if ($buyer->emailNotificationsEnabled()) {
                $buyer->notify(new TicketCreated($ticket));
            }
        }
    }
}
