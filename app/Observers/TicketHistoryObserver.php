<?php

namespace App\Observers;

use App\Models\Auth\User;
use App\Models\ReturnTask\ReturnTask;
use App\Models\Ticket\Ticket;
use App\Models\Ticket\TicketHistory;
use App\Notifications\Api\User\NewTicketMessage;
use App\Services\Sms\SmsService;
use Illuminate\Support\Facades\Config;

class TicketHistoryObserver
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
     * Handle the TicketHistory "created" event.
     *
     * @param TicketHistory $ticketHistory
     * @return void
     */
    public function created(TicketHistory $ticketHistory)
    {
        /** @var Ticket $ticket */
        $ticket = $ticketHistory->ticket;
        /** @var User $createdUser */
        $createdUser = $ticketHistory ? $ticketHistory->createdUser : null;

        if ($createdUser && ($createdUser->isAdmin() || $createdUser->isManager())) {
            $ticket->employee_id = $createdUser->id;
            $buyerHistoryQuery = TicketHistory::query()
                ->where('ticket_id', $ticketHistory->ticket_id)
                ->where('created_by', $ticket->buyer_id);
            if ($buyerHistoryQuery->count() > 0 || $ticket->createdUser->isBuyer()) {
                $ticket->status = Ticket::STATUS_INACTIVE;
            }
            $ticket->save();
        } elseif ($createdUser && $createdUser->isBuyer()) {
            $ticket->status = Ticket::STATUS_ACTIVE;
            $ticket->unsetEventDispatcher();
            $ticket->save();
        }

        if (is_null($ticketHistory->message) && $ticket->returnTask) {
            $returnTask = $ticket->returnTask;
            if ($ticket->returnTask->status == ReturnTask::STATUS_TICKET) {
                $returnTask->status = ReturnTask::STATUS_LABEL;
                $returnTask->unsetEventDispatcher();
                $returnTask->save();
            }
        }

        $this->sendBuyerNotification($ticketHistory);
    }

    public function deleted(TicketHistory $ticketHistory)
    {
        /** @var Ticket $ticket */
        $ticket = $ticketHistory->ticket;
        $secondLastHistory = TicketHistory::query()->latest('created_at')->first();
        $secondLastHistoryCreatedUser = $secondLastHistory ? $secondLastHistory->createdUser : null;
        if (($secondLastHistoryCreatedUser && $secondLastHistoryCreatedUser->isBuyer())
            || $ticket->createdUser->isBuyer()) {
            $ticket->status = Ticket::STATUS_ACTIVE;
        } else {
            $ticket->status = Ticket::STATUS_INACTIVE;
        }
        $ticket->unsetEventDispatcher();
        $ticket->save();
    }

    /**
     * @param TicketHistory $ticketHistory
     * @return void
     */
    protected function sendBuyerNotification(TicketHistory $ticketHistory): void
    {
        if ($ticketHistory->createdUser
            && ($ticketHistory->createdUser->isAdmin() || $ticketHistory->createdUser->isManager())) {
            /** @var Ticket $ticket */
            $ticket = $ticketHistory->ticket;
            if ($ticket->buyer && $ticket->buyer->profile) {
                /** @var User $buyer */
                $buyer = $ticket->buyer;
                if ($buyer->emailNotificationsEnabled()) {
                    $buyer->notify(new NewTicketMessage($ticket));
                    $smsService = new SmsService;
                    try {
                        $smsService->sendMessage(
                            $this->makeHistorySms($buyer, $ticket),
                            $buyer->profile->cell_phone
                        );
                    } catch (\Exception $ex) {
                        //
                    }
                }
            }
        }
    }

    /**
     * @param User $buyer
     * @param Ticket $ticket
     * @return string
     */
    private function makeHistorySms(User $buyer, Ticket $ticket): string
    {
        return $buyer->fullName() . ', \n' .
            'Your ticket ' . Config::get('app.frontendDomain') . '/tickets/' . $ticket->id .
            ' has a new reply.\n' .
            'Title: ' . $ticket->title . '\n' .
            'Thank you.';
    }
}
