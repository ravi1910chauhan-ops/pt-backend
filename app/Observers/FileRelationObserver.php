<?php

namespace App\Observers;

use App\Models\Auth\User;
use App\Models\File\FileRelation;
use App\Models\ReturnTask\ReturnTask;
use App\Models\Ticket\Ticket;
use App\Models\Ticket\TicketHistory;
use App\Services\Ticket\TicketHistoryService;

class FileRelationObserver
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
     * Handle the FileRelation "deleted" event.
     *
     * Todo: Remove from observers and refactor
     * @SuppressWarnings(PHPMD.NPathComplexity)
     *
     * @param FileRelation $fileRelation
     * @return void
     */
    public function deleted(FileRelation $fileRelation)
    {
        $ticket = null;
        $ticketHistory = null;
        $ticketHistoryService = new TicketHistoryService();
        if ($fileRelation->model == FileRelation::MODEL_TICKET_HISTORY) {
            /** @var TicketHistory $ticketHistory */
            $ticketHistory = TicketHistory::query()->where('id', $fileRelation->model_id)->first();
        }
        if ($fileRelation->model == FileRelation::MODEL_TICKET) {
            $ticket = Ticket::query()->where('id', $fileRelation->model_id)->first();
        }

        if ($ticketHistory) {
            /** @var Ticket $ticket */
            $ticket = $ticketHistory->ticket;
            if ($ticketHistory->files()->count() == 0) {
                $ticketHistory->delete();
            }
        }

        if ($ticket) {
            // because files for the tickets and files for the ticket history(message) are stored in different places
            // in order to count are there any files attached to ticket and its messages we need to check in two places

            // because of bad db structure it is not possible to check are there messages with files or not
            // so we need to check it via checking message field is null
            $messagesWithFiles = TicketHistory::where('ticket_id', $ticket->id)
                ->whereNull('message')->count();
            $ticketFiles = FileRelation::where('model_id', $ticket->id)
                ->where('model', FileRelation::MODEL_TICKET)->count();
            if ($ticket->returnTask
                && $ticket->returnTask->status == ReturnTask::STATUS_LABEL
                && $messagesWithFiles === 0
                && $ticketFiles === 0
            ) {
                $ticket->returnTask->status = ReturnTask::STATUS_TICKET;
                $ticket->returnTask->unsetEventDispatcher();
                $ticket->returnTask->update();
            }

            /** @var TicketHistory $latestTicketHistory */
            $latestTicketHistory = $ticket->lastHistory;
            $latestTicketHistoryCreatedRole = $latestTicketHistory ? $latestTicketHistory->createdUser->role_id : null;
            if ($latestTicketHistoryCreatedRole == User::ROLE_BUYER
                || $ticket->history()->where('created_by', $ticket->buyer_id)->count() === 0) {
                $ticket->status = Ticket::STATUS_ACTIVE;
                $ticket->unsetEventDispatcher();
                $ticketHistoryService->updateTicketLastHistoryRole($ticket, null);
                $ticket->save();
            }
        }
    }
}
