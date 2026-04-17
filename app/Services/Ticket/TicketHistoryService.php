<?php
/**
 * Copyright © 2020 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Services\Ticket;

use App\Models\Ticket\TicketHistory;
use Exception;
use App\Models\Ticket\Ticket;
use Illuminate\Support\Facades\DB;
use App\Models\File\FileRelation;
use Illuminate\Support\Arr;
use App\Models\Auth\User;

/**
 * Class TicketHistoryService
 * @package App\Services\TicketHistoryService
 */
class TicketHistoryService
{
    /**
     * @param Ticket $ticket
     * @param array $data
     * @param User $user
     * @return TicketHistory|null
     */
    public function create(Ticket $ticket, array $data, User $user): ?TicketHistory
    {
        DB::beginTransaction();
        try {
            /** @var TicketHistory $history */
            $history = TicketHistory::query()->create(
                [
                    'buyer_id' => $ticket->buyer_id,
                    'message' => Arr::get($data, 'fileIds') ? null : Arr::get($data, 'message'),
                    'ticket_id' => $ticket->id,
                    'created_by' => $user->id,
                ]
            );
            $this->createFileRelation($history, $data);
            $this->updateTicketLastHistoryRole($history->ticket, $user);
        } catch (Exception $exception) {
            DB::rollBack();
            return null;
        }

        DB::commit();
        return $history;
    }

    /**
     * @param TicketHistory $history
     * @param array $data
     * @return TicketHistory|null
     */
    public function update(TicketHistory $history, array $data): ?TicketHistory
    {
        DB::beginTransaction();
        try {
            $history->message = Arr::get($data, 'message');
            $history->save();
        } catch (Exception $exception) {
            DB::rollBack();
            return null;
        }

        DB::commit();
        return $history;
    }

    /**
     * @param TicketHistory $history
     * @param array $data
     * @return void
     */
    private function createFileRelation(TicketHistory $history, array $data): void
    {
        $insertArray = [];
        $fileIds = Arr::get($data, 'fileIds', []);

        foreach ($fileIds as $fileId) {
            $insertArray[] = [
              'model' => FileRelation::MODEL_TICKET_HISTORY,
              'model_id' => $history->id,
              'file_id' => $fileId,
              'created_at' => time(),
              'updated_at' => time(),
            ];
        }

        FileRelation::query()->insert($insertArray);
    }

    /**
     * @param TicketHistory $history
     * @return bool
     */
    public function delete(TicketHistory $history): bool
    {
        DB::beginTransaction();
        try {
            $files = $history->files;
            /** @var Ticket $ticket */
            $ticket = $history->ticket;
            $history->delete();
            $this->updateTicketLastHistoryRole($ticket, null);
            foreach ($files as $file) {
                if ($file->file) {
                    $file->file->delete();
                }
                $file->delete();
            }
        } catch (Exception $e) {
            DB::rollBack();
            return false;
        }

        DB::commit();
        return true;
    }

    /**
     * @param Ticket $ticket
     * @param User|null $user
     * @return void
     */
    public function updateTicketLastHistoryRole(Ticket $ticket, ?User $user): void
    {
        if (is_null($user)) {
            /** @var TicketHistory $lastHistory */
            $lastHistory = $ticket->lastHistory;
            $ticket->last_message_role = Ticket::getLastMessageRole(
                $lastHistory ? $lastHistory->createdUser : $ticket->createdUser
            );
        } else {
            $ticket->last_message_role = Ticket::getLastMessageRole($user);
        }
        $ticket->save();
    }
}
