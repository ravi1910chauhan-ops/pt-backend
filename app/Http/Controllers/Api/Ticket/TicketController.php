<?php

namespace App\Http\Controllers\Api\Ticket;

use App\Exceptions\GeneralException;
use App\Exceptions\MessagesList;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\FormRequest;
use App\Http\Requests\Api\Ticket\TicketChange;
use App\Http\Requests\Api\Ticket\TicketChangeStatus;
use App\Http\Requests\Api\Ticket\TicketChangeTicketType;
use App\Http\Requests\Api\Ticket\TicketCreate;
use App\Http\Requests\Api\Ticket\TicketDelete;
use App\Http\Requests\Api\Ticket\TicketFilesList;
use App\Http\Requests\Api\Ticket\TicketHistoryCreate;
use App\Http\Requests\Api\Ticket\TicketHistoryDelete;
use App\Http\Requests\Api\Ticket\TicketHistoryList;
use App\Http\Requests\Api\Ticket\TicketHistoryUpdate;
use App\Http\Requests\Api\Ticket\TicketList;
use App\Http\Requests\Api\Ticket\TicketTypeCreate;
use App\Http\Requests\Api\Ticket\TicketTypeDelete;
use App\Http\Requests\Api\Ticket\TicketTypeList;
use App\Http\Requests\Api\Ticket\TicketUpdate;
use App\Http\Resources\Api\Csv\CsvResource;
use App\Http\Resources\Api\Csv\Ticket\TicketExportResource;
use App\Http\Resources\Api\File\FileResource;
use App\Http\Resources\Api\Ticket\TicketHistoryResource;
use App\Http\Resources\Api\Ticket\TicketListResource;
use App\Http\Resources\Api\Ticket\TicketResource;
use App\Http\Resources\Api\Ticket\TicketTypeResource;
use App\Models\Auth\User;
use App\Models\Csv\Csv;
use App\Models\Ticket\Ticket;
use App\Models\Ticket\TicketHistory;
use App\Models\Ticket\TicketType;
use App\Services\Permissions\RoleService;
use App\Services\Ticket\TicketHistoryService;
use App\Services\Ticket\TicketService;
use Carbon\Carbon;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TicketController extends Controller
{

    /**
     * @param TicketCreate $ticketCreate
     * @param TicketService $service
     * @return TicketResource
     */
    public function create(TicketCreate $ticketCreate, TicketService $service): TicketResource
    {
        return new TicketResource($service->create($ticketCreate->all(), Auth::user()));
    }

    /**
     * @param TicketTypeCreate $ticketCreate
     * @param TicketService $service
     * @return TicketTypeResource
     */
    public function createTicketType(TicketTypeCreate $ticketCreate, TicketService $service): TicketTypeResource
    {
        return new TicketTypeResource($service->createTicketType($ticketCreate->all()));
    }

    /**
     * @param TicketTypeList $request
     * @return AnonymousResourceCollection
     */
    public function listTicketType(TicketTypeList $request): AnonymousResourceCollection
    {
        $ticketTypeList = TicketType::filter($request->all())
            ->byOrder('id', $request->getSortOrder(), $request->getSortField());
        if ($request->getPerPage() < 0) {
            return TicketTypeResource::collection($ticketTypeList->get());
        }
        return TicketTypeResource::collection($ticketTypeList->paginate($request->getPerPage()));
    }

    /**
     * @param Ticket $item
     * @param TicketFilesList $request
     * @param RoleService $roleService
     * @param TicketService $service
     * @return AnonymousResourceCollection
     */
    public function listTicketFiles(
        Ticket $item,
        TicketFilesList $request,
        RoleService $roleService,
        TicketService $service
    ): AnonymousResourceCollection {
        /** @var User $user */
        $user = Auth::user();
        if ($user->isBuyer() && $item->buyer_id != $user->id) {
            abort(403, MessagesList::FORBIDDEN);
        }
        $ticketFileList = $service->getFilesQuery($request, $item, $user);
        if ($request->getPerPage() < 0) {
            return FileResource::collection($ticketFileList->get());
        }
        return FileResource::collection($ticketFileList->paginate($request->getPerPage()));
    }

    /**
     * @param TicketDelete $request
     * @param TicketService $service
     * @return Response
     */
    public function delete(TicketDelete $request, TicketService $service): Response
    {
        $item = Ticket::where('id', $request->get('id'))->firstOrFail();
        $service->delete($item);

        return response("", 204);
    }

    /**
     * @param TicketList $request
     * @return AnonymousResourceCollection
     */
    public function list(TicketList $request): AnonymousResourceCollection
    {
        /** @var User $user */
        $user = Auth::user();
        $query = Ticket::filter($request->all())->withAll();

        $query->select(DB::raw('tickets.id,tickets.buyer_id,
            tickets.title,tickets.description,tickets.priority,tickets.created_at,tickets.employee_id,
            tickets.updated_at,tickets.created_by,tickets.status,
            tickets.last_message_role,users.uid as uid'))
            ->leftJoin('users', 'tickets.buyer_id', 'users.id')
            ->leftJoin('file_relations', 'tickets.id', 'file_relations.model_id')
            ->bySearch($request->get('search'), $user);

        if ($user && $user->isBuyer()) {
            $query->where('buyer_id', $user->id);
        }
        $query->groupBy('tickets.id')
        ->byOrder(
            'tickets.id',
            $request->getSortOrder(),
            $request->getSortField()
        );

        return TicketListResource::collection($query->paginate($request->getPerPage()));
    }

    /**
     * @param Ticket $ticket
     * @return TicketResource
     */
    public function view(Ticket $ticket): TicketResource
    {
        /** @var User $user */
        $user = Auth::user();
        if ($user->isBuyer() && $ticket->buyer_id != $user->id) {
            abort(403, MessagesList::FORBIDDEN);
        }
        return new TicketResource($ticket);
    }

    /**
     * @param Ticket $ticket
     * @param TicketChangeStatus $request
     * @param TicketService $service
     * @return TicketResource
     */
    public function changeStatus(Ticket $ticket, TicketChangeStatus $request, TicketService $service): TicketResource
    {
        return new TicketResource($service->changeStatus($ticket, $request->get('status')));
    }

    /**
     * @param TicketTypeDelete $request
     * @return Response
     */
    public function deleteType(TicketTypeDelete $request): Response
    {
        $item = TicketType::where('id', $request->get('id'))->firstOrFail();
        $item->delete($item);

        return response("", 204);
    }

    /**
     * @param TicketList $request
     * @return CsvResource
     * @throws GeneralException
     */
    public function export(TicketList $request): CsvResource
    {
        $resource = new Csv();
        /** @var User $user */
        $user = Auth::user();
        $query = Ticket::filter($request->all())->withAll();
        $query->bySearch($request->get('search'), $user)
            ->select(DB::raw('tickets.id,tickets.buyer_id,
            tickets.title,tickets.description,tickets.priority,tickets.created_at,tickets.employee_id,
            tickets.updated_at,tickets.created_by,tickets.status,tickets.last_message_role,users.uid as uid'))
            ->leftJoin('users', 'tickets.buyer_id', 'users.id')
            ->leftJoin('ticket_type_relations', 'tickets.id', 'ticket_type_relations.ticket_id')
            ->distinct()
            ->byOrder(
                'tickets.id',
                $request->getSortOrder(),
                $request->getSortField()
            );
        if ($user->isBuyer()) {
            $query->where('buyer_id', $user->id);
        }

        $fileName = $this->getFileName($request);
        $resource->url = TicketExportResource::exportCSV($query->get(), $fileName);
        return new CsvResource($resource);
    }

    /**
     * @param FormRequest $request
     * @return string
     */
    public function getFileName(FormRequest $request): string
    {
        $search = !empty($request->get('search')) ? ' ' . $request->get('search') : '';
        $filterByStatus = !empty($request->get('status')) ?
            ' ' . Ticket::getStatusName($request->get('status')) : '';
        $filterByPriority = !empty($request->get('priority'))
            ? ' ' . Ticket::getPriorityName($request->get('priority')) : '';
        $filterByType = !empty($request->get('type'))
            ? ' ' . Ticket::getTypeName($request->get('type')) : '';
        $filterByFiles = !empty($request->get('files')) ? ' Files ' : '';
        $filterByLastMessage = TicketService::getTicketLastMessageFilterName($request);
        $buyerFilter = TicketService::getTicketBuyerFilterName($request);
        $employeeFilter = TicketService::getTicketEmployeeFilterName($request);
        $dateFilter = explode(',', (string)$request->get('createdDate'));
        if (count($dateFilter) === 1 && !empty($dateFilter[0])) {
            $filterByCreated = ' ' . Carbon::createFromTimestamp($dateFilter[0])->format('m-d-Y');
        } else if (count($dateFilter) === 2) {
            $filterByCreated = ' ' . Carbon::createFromTimestamp($dateFilter[1])->format('m-d-Y');
        } else {
            $filterByCreated = '';
        }

        return Carbon::now()->format('m-d-Y') . ' Tickets List' . $search . $filterByStatus .
            $filterByPriority . $filterByType . $buyerFilter . $employeeFilter . $filterByFiles .
            $filterByLastMessage . $filterByCreated;
    }

    /**
     * @param Ticket $item
     * @param TicketChange $request
     * @param TicketService $service
     * @return TicketResource
     */
    public function change(Ticket $item, TicketChange $request, TicketService $service): TicketResource
    {
        return new TicketResource($service->change($item, $request->all(), $request));
    }

    /**
     * @param Ticket $item
     * @param TicketUpdate $ticketUpdate
     * @param TicketService $service
     * @return TicketResource
     */
    public function update(Ticket $item, TicketUpdate $ticketUpdate, TicketService $service): TicketResource
    {
        return new TicketResource($service->update($item, $ticketUpdate->all()));
    }

    /**
     * @param Ticket $ticket
     * @param TicketHistoryList $request
     * @return AnonymousResourceCollection
     */
    public function ticketHistory(Ticket $ticket, TicketHistoryList $request): AnonymousResourceCollection
    {
        /** @var User $user */
        $user = Auth::user();
        $query = $ticket->history();
        if ($user->isBuyer() && $ticket->buyer_id != $user->id) {
            abort(403, MessagesList::FORBIDDEN);
        }
        if ($user->isBuyer()) {
            $users = User::query()->whereIn('role_id', [User::ROLE_ADMIN, User::ROLE_MANAGER])->get(['id']);
            $messageSenderIds = array_merge(collect($users)->pluck('id')->toArray(), [$user->id]);
            $query->where('buyer_id', $user->id);
            $query->whereIn('created_by', $messageSenderIds);
        }
        $query->byOrder(
            'created_at',
            null,
            null
        );

        return TicketHistoryResource::collection($query->paginate($request->getPerPage()));
    }

    /**
     * @param Ticket $ticket
     * @param TicketHistoryCreate $request
     * @param TicketHistoryService $service
     * @return TicketHistoryResource
     */
    public function createTicketHistory(
        Ticket $ticket,
        TicketHistoryCreate $request,
        TicketHistoryService $service
    ): TicketHistoryResource {
        /** @var User $user */
        $user = Auth::user();
        return new TicketHistoryResource($service->create($ticket, $request->all(), $user));
    }

    /**
     * @param TicketHistory $history
     * @param TicketHistoryUpdate $request
     * @param TicketHistoryService $service
     * @return TicketHistoryResource
     */
    public function updateTicketHistory(
        TicketHistory $history,
        TicketHistoryUpdate $request,
        TicketHistoryService $service
    ): TicketHistoryResource {
        return new TicketHistoryResource($service->update($history, $request->all()));
    }

    /**
     * @param TicketHistory $history
     * @param TicketHistoryDelete $request
     * @param TicketHistoryService $service
     * @return Response
     */
    public function deleteTicketHistory(
        TicketHistory $history,
        TicketHistoryDelete $request,
        TicketHistoryService $service
    ): Response {
        $service->delete($history);
        return response("", 204);
    }

    /**
     * @param int $id
     * @param TicketChangeTicketType $request
     * @param TicketService $service
     * @return TicketTypeResource
     */
    public function changeTicketType(
        int $id,
        TicketChangeTicketType $request,
        TicketService $service
    ): TicketTypeResource {
        $ticketType = TicketType::where('id', $id)->first();
        return new TicketTypeResource(
            $service->changeTicketType($ticketType, $request->get('title'))
        );
    }
}
