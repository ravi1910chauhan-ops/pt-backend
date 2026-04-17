<?php
/**
 * Copyright © 2020 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Services\Ticket;

use App\Http\Requests\Api\FormRequest;
use App\Http\Requests\Api\Ticket\TicketChange;
use App\Models\Auth\User;
use App\Models\File\File;
use App\Models\File\FileRelation;
use App\Models\ReturnTask\ReturnTask;
use App\Models\Ticket\Ticket;
use App\Models\Ticket\TicketType;
use App\Models\Ticket\TicketTypeRelation;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

/**
 * Class TicketService
 * @package App\Services\TicketService
 */
class TicketService
{
    /**
     * @param array $data
     * @param User $user
     * @return Ticket|null
     */
    public function create(array $data, User $user): ?Ticket
    {
        DB::beginTransaction();
        try {
            /** @var Ticket $ticket */
            $ticket = Ticket::query()->create(
                [
                    'buyer_id' => $data['buyerId'],
                    'title' => $data['title'],
                    'description' => $data['description'],
                    'priority' => $data['priority'],
                    'created_by' => $user->id,
                    'last_message_role' => Ticket::getLastMessageRole($user),
                    'status' => Ticket::STATUS_ACTIVE,
                    'employee_id' => $user->isAdmin() || $user->isManager() ? $user->id : null,
                ]
            );
            $this->createFileRelation($ticket, $data);
            $this->createTicketTypeRelation($ticket, $data);
        } catch (Exception $exception) {
            DB::rollBack();
            return null;
        }

        DB::commit();
        return $ticket;
    }

    /**
     * @param ReturnTask $returnTask
     * @param array $data
     * @param User $user
     * @return Ticket|null
     */
    public function createFromReturnTask(ReturnTask $returnTask, array $data, User $user): ?Ticket
    {
        $data['priority'] = Ticket::PRIORITY_LOW;
        $fileIds = Arr::get($data, 'fileIds') ?? [];
        $data['fileIds'] = $fileIds;
        $ticket = $this->create($data, $user);
        $returnTask->update(
            [
                'ticket_id' => $ticket->id,
                'status' => ReturnTask::STATUS_TICKET
            ]
        );
        return $ticket;
    }

    /**
     * @param Ticket $ticket
     * @param array $data
     * @return Ticket|null
     */
    public function update(Ticket $ticket, array $data): ?Ticket
    {
        DB::beginTransaction();
        try {
            $ticket->buyer_id = Arr::get($data, 'buyerId');
            $ticket->priority = Arr::get($data, 'priority');
            $ticket->employee_id = Arr::get($data, 'employeeId');
            $ticket->save();
        } catch (Exception $exception) {
            DB::rollBack();
            return null;
        }

        DB::commit();
        return $ticket;
    }

    /**
     * @param Ticket $ticket
     * @param array $data
     * @return void
     */
    private function createFileRelation(Ticket $ticket, array $data): void
    {
        $insertArray = [];
        $fileIds = Arr::get($data, 'fileIds', []);

        foreach ($fileIds as $fileId) {
            $insertArray[] = [
                'model' => FileRelation::MODEL_TICKET,
                'model_id' => $ticket->id,
                'file_id' => $fileId,
                'created_at' => time(),
                'updated_at' => time(),
            ];
        }

        FileRelation::query()->insert($insertArray);
    }

    /**
     * @param Ticket $ticket
     * @param array $data
     * @return void
     */
    private function createTicketTypeRelation(Ticket $ticket, array $data): void
    {
        $insertArray = [];
        $typeIds = Arr::get($data, 'typeIds', []);

        foreach ($typeIds as $typeId) {
            $insertArray[] = [
                'ticket_id' => $ticket->id,
                'ticket_type_id' => $typeId,
                'created_at' => time(),
                'updated_at' => time(),
            ];
        }

        TicketTypeRelation::query()->insert($insertArray);
        TicketType::query()->whereIn('id', $typeIds)->update(['is_used' => true]);
    }

    /**
     * @param type $data
     * @return TicketType
     */
    public function createTicketType($data): TicketType
    {
        return TicketType::query()->create(
            [
                'title' => $data['title']
            ]
        );
    }

    /**
     * @param Ticket $item
     * @return bool
     */
    public function delete(Ticket $item): bool
    {
        DB::beginTransaction();
        try {
            $files = $item->files;
            ReturnTask::where('ticket_id', $item->id)->update(['ticket_id' => null]);
            $item->delete();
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
     * @param FormRequest $request
     * @param Ticket $item
     * @return mixed
     */
    public function getFilesQuery(FormRequest $request, Ticket $item, ?User $user = null): mixed
    {
        $historyIds = $item->history();
        if ($user && $user->isBuyer()) {
            $historyIds->where('buyer_id', $user->id);
        }
        $historyIds = $historyIds->pluck('id')->toArray();
        return File::join('file_relations', 'file_relations.file_id', '=', 'files.id')
            ->select(['*', 'files.id as id'])
            ->where(function ($q) use ($item) {
                $q->where('file_relations.model', FileRelation::MODEL_TICKET);
                $q->where('file_relations.model_id', $item->id);
            })
            ->orWhere(function ($q) use ($historyIds) {
                $q->where('file_relations.model', FileRelation::MODEL_TICKET_HISTORY);
                $q->whereIn('file_relations.model_id', $historyIds);
            })
            ->byOrder(
                'files.id',
                $request->getSortOrder(),
                $request->getSortField() ? 'files.'.$request->getSortField() : ''
            );
    }

    /**
     * @param Ticket $ticket
     * @param int $status
     * @return Ticket
     */
    public function changeStatus(Ticket $ticket, int $status): Ticket
    {
        $ticket->update(['status' => $status]);
        return $ticket;
    }

    /**
     * @param Ticket $model
     * @param array $data
     * @param TicketChange $request
     * @return Ticket
     */
    public function change(Ticket $model, array $data, TicketChange $request): Ticket
    {
        foreach ($data as $key => $value) {
            if ($key == 'employeeId' && is_null($value) && isset($request->rules()[$key])) {
                $model->{$model->mapField($key)} = $value;
            }
            if ($key != 'typeIds' && !is_null($value) && isset($request->rules()[$key])) {
                $model->{$model->mapField($key)} = $value;
            }
            if ($key == 'typeIds' && !is_null($value) && isset($request->rules()[$key])) {
                DB::table('ticket_type_relations')->where('ticket_id', $model->id)->delete();
                $this->createTicketTypeRelation($model, ['typeIds' => $value]);
            }
        }
        $model->save();
        return $model;
    }

    /**
     * @param Request $request
     * @return string
     */
    public static function getTicketBuyerFilterName(Request $request): string
    {
        $buyers = User::query()->whereIn('id', explode(',', $request->get('buyerIds') ?? ''))->get();
        $buyersIds = '';
        foreach ($buyers as $buyer) {
            $buyersIds .= ' ' . $buyer->uid;
        }
        return !empty($request->get('buyerIds')) ? ' Buyer ID' . $buyersIds : '';
    }

    /**
     * @param Request $request
     * @return string
     */
    public static function getTicketEmployeeFilterName(Request $request): string
    {
        $employees = User::query()->whereIn('id', explode(',', $request->get('employeeIds') ?? ''))->get();
        $employeesIds = '';
        foreach ($employees as $employee) {
            $employeesIds .= ' ' . $employee->uid;
        }
        return !empty($request->get('employeeIds')) ? ' Employee ID' . $employeesIds : '';
    }

    /**
     * @param Request $request
     * @return string
     */
    public static function getTicketLastMessageFilterName(Request $request): string
    {
        $filterByLastMessage = '';
        if ($request->get('lastMessage') == 'employee') {
            $filterByLastMessage = ' Last Message by Employee ';
        }
        if ($request->get('lastMessage') == 'buyer') {
            $filterByLastMessage = ' Last Message by Buyer ';
        }

        return $filterByLastMessage;
    }

    /**
     * @param TicketType $ticketType
     * @param string $title
     * @return TicketType
     */
    public function changeTicketType(TicketType $ticketType, string $title): TicketType
    {
        $ticketType->update(['title' => $title]);
        return $ticketType;
    }
}
