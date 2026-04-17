<?php

namespace App\Http\Controllers\Api\Backup;

use App\Http\Controllers\Controller;
use App\Services\Backup\BackupService;
use App\Http\Resources\Api\Backup\BackupTaskResource;
use App\Http\Requests\Api\Backup\BackupTaskCreate;
use App\Http\Requests\Api\Backup\BackupTaskList;
use App\Models\Backup\BackupTask;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use App\Exceptions\MessagesList;
use App\Http\Requests\Api\Backup\BackupTaskRestore;
use Illuminate\Http\Response;
use App\Http\Requests\Api\Backup\BackupTaskDelete;
use App\Validators\ErrorList;
use Illuminate\Support\Facades\DB;

class BackupTaskController extends Controller
{
    /**
     * @param BackupTaskCreate $request
     * @param BackupService $service
     * @return BackupTaskResource
     */
    public function create(BackupTaskCreate $request, BackupService $service): BackupTaskResource|Response
    {
        if (!$service->canCreateBackup()) {
            return response(ErrorList::createError(ErrorList::CAN_CREATE_BACKUP), 422);
        }

        $model = $service->create($request->all());

        return new BackupTaskResource($model);
    }

    /**
     * @param BackupTaskList $backupTaskListRequest
     * @return AnonymousResourceCollection
     */
    public function list(BackupTaskList $backupTaskListRequest): AnonymousResourceCollection
    {
        $backupTaskList = BackupTask::filter($backupTaskListRequest->all())
            ->where('task_type', 'backup')
            ->byOrder('id', $backupTaskListRequest->getSortOrder(), $backupTaskListRequest->getSortField());
        if ($backupTaskListRequest->getPerPage() < 0) {
            return BackupTaskResource::collection($backupTaskList->get());
        }
        return BackupTaskResource::collection($backupTaskList->paginate($backupTaskListRequest->getPerPage()));
    }

    /**
     * @param type $id
     * @return BackupTaskResource
     */
    public function view($id): BackupTaskResource
    {
        return new BackupTaskResource($this->findModel((int)$id));
    }

    /**
     * @param int $id
     * @return BackupTask
     */
    private function findModel(int $id): BackupTask
    {
        $backupTask = BackupTask::where('id', $id)->where('task_type', 'backup')->first();
        if (!$backupTask) {
            abort(404, MessagesList::NOT_FOUND);
        }
        return $backupTask;
    }

    /**
     * @param BackupTaskRestore $restoreBackupTask
     * @param BackupService $service
     * @return BackupTaskResource
     */
    public function restore(BackupTaskRestore $restoreBackupTask, BackupService $service): BackupTaskResource
    {
        $model = $service->restore($this->findModel($restoreBackupTask->get('id')));

        return new BackupTaskResource($model);
    }

    /**
     * @param BackupTaskDelete $invoiceDelete
     * @return Response
     */
    public function delete(BackupTaskDelete $invoiceDelete): Response
    {
        $item = BackupTask::where('id', $invoiceDelete->get('id'))->firstOrFail();
        $item->delete();

        return response("", 204);
    }
}
