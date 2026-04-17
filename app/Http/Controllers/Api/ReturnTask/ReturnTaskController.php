<?php

namespace App\Http\Controllers\Api\ReturnTask;

use App\Exceptions\GeneralException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\ReturnTask\ReturnTaskChange;
use App\Http\Requests\Api\ReturnTask\ReturnTaskCreate;
use App\Http\Requests\Api\ReturnTask\ReturnTaskList;
use App\Http\Requests\Api\ReturnTask\ReturnTaskSerialCreate;
use App\Http\Requests\Api\ReturnTask\ReturnTaskStatusBulk;
use App\Http\Requests\Api\ReturnTask\ReturnTaskUpdate;
use App\Http\Requests\Api\ReturnTask\ReturnTicketCreate;
use App\Http\Resources\Api\Csv\CsvResource;
use App\Http\Resources\Api\Csv\ReturnTask\ReturnTaskExportResource;
use App\Http\Resources\Api\ReturnTask\ReturnTaskResource;
use App\Http\Resources\Api\ReturnTask\ReturnTaskSerialResource;
use App\Http\Resources\Api\Ticket\TicketResource;
use App\Http\Resources\Traits\ExportTrait;
use App\Models\Auth\User;
use App\Models\Csv\Csv;
use App\Models\ReturnTask\ReturnTask;
use App\Services\ReturnTask\ReturnTaskSerialService;
use App\Services\ReturnTask\ReturnTaskService;
use App\Services\Ticket\TicketHistoryService;
use App\Services\Ticket\TicketService;
use Carbon\Carbon;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;

class ReturnTaskController extends Controller
{

    /**
     * @param ReturnTaskCreate $request
     * @param ReturnTaskService $service
     * @return ReturnTaskResource
     */
    public function create(ReturnTaskCreate $request, ReturnTaskService $service): ReturnTaskResource
    {
        /** @var User $user */
        $user = Auth::user();
        return new ReturnTaskResource($service->create($request->all(), $user));
    }

    /**
     * @param ReturnTask $returnTask
     * @param ReturnTaskUpdate $request
     * @param ReturnTaskService $service
     * @return ReturnTaskResource
     */
    public function update(
        ReturnTask $returnTask,
        ReturnTaskUpdate $request,
        ReturnTaskService $service
    ): ReturnTaskResource {
        return new ReturnTaskResource($service->update($returnTask, $request->all()));
    }

    /**
     * @param ReturnTask $returnTask
     * @param ReturnTaskChange $request
     * @param ReturnTaskService $service
     * @return ReturnTaskResource
     */
    public function change(
        ReturnTask $returnTask,
        ReturnTaskChange $request,
        ReturnTaskService $service
    ): ReturnTaskResource {
        return new ReturnTaskResource($service->change($returnTask, $request->all()));
    }

    /**
     * @param ReturnTask $returnTask
     * @param ReturnTaskService $service
     * @return Response
     */
    public function delete(
        ReturnTask $returnTask,
        ReturnTaskService $service
    ): Response {
        if ($returnTask->status != ReturnTask::STATUS_READY) {
            abort(403);
        }

        $service->delete($returnTask);

        return response("", 204);
    }

    /**
     * @param ReturnTaskList $request
     * @return AnonymousResourceCollection
     */
    public function list(ReturnTaskList $request): AnonymousResourceCollection
    {
        $query = ReturnTask::filter($request->all())->with([
            'items',
            'receipt',
            'receipt.buyer',
            'ticket',
            'ticket.buyer',
            'createdUser',
            'createdUser.profile',
            'trackingNumbers',
            'items',
            'rmaTrackings',
            'rmaTrackings.rmaItems',
        ])->withAggregate('ticket', 'buyer_id');
        $query->byOrder('created_at', $request->getSortOrder(), $request->getSortField())
            ->bySearch($request->get('search'));
        return ReturnTaskResource::collection($query->paginate($request->getPerPage()));
    }

    /**
     * @param ReturnTaskList $request
     * @return CsvResource
     * @throws GeneralException
     */
    public function export(ReturnTaskList $request): CsvResource
    {
        $resource = new Csv();
        $query = ReturnTask::filter($request->all())->with([
            'items',
            'receipt',
            'receipt.buyer',
            'ticket',
            'ticket.buyer',
            'createdUser',
            'createdUser.profile',
            'items',
            'rmaTrackings',
            'rmaTrackings.rmaItems',
        ])->withAggregate('ticket', 'buyer_id');

        $fileName = ExportTrait::removeRestrictedChars(Carbon::now()->format('m-d-Y') . ' Return tasks list');
        $resource->url = ReturnTaskExportResource::exportCSV(
            $query->byOrder('id', null, null)->bySearch($request->get('search'))->get(),
            $fileName
        );
        return new CsvResource($resource);
    }

    /**
     * @param ReturnTask $returnTask
     * @return ReturnTaskResource
     */
    public function view(ReturnTask $returnTask): ReturnTaskResource
    {
        return new ReturnTaskResource($returnTask);
    }

    /**
     * @param ReturnTask $returnTask
     * @param TicketService $service
     * @param ReturnTicketCreate $request
     * @return TicketResource
     */
    public function ticket(ReturnTask $returnTask, TicketService $service, ReturnTicketCreate $request): TicketResource
    {
        /** @var User $user */
        $user = Auth::user();
        return new TicketResource($service->createFromReturnTask($returnTask, $request->all(), $user));
    }

    /**
     * @param ReturnTaskSerialCreate $request
     * @param ReturnTaskSerialService $service
     * @return ReturnTaskSerialResource
     */
    public function createSerial(
        ReturnTaskSerialCreate $request,
        ReturnTaskSerialService $service
    ): ReturnTaskSerialResource {
        return new ReturnTaskSerialResource($service->create($request->all()));
    }

    /**
     * @param ReturnTaskStatusBulk $request
     * @param ReturnTaskService $service
     * @param TicketHistoryService $ticketHistoryservice
     * @return Response
     *
     * TODO: It seems that this endpoint could be removed because frontend do not use it.
     * and just sending return tasks to tickets one by one with filling messages themselves
     */
    public function returnTaskStatusBulk(
        ReturnTaskStatusBulk $request,
        ReturnTaskService $service,
        TicketHistoryService $ticketHistoryservice
    ): Response {
        $service->changeReturnTaskStatusBulk($request->all(), $ticketHistoryservice);
        return response("", 204);
    }
}
