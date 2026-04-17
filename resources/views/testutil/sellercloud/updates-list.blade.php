@php use App\Models\Synchronize\SynchronizeTask; @endphp

<html>
<body>
<table border="1" cellpadding="10" cellspacing="0" >
    <tr>
        <th>ID</th>
        <th>Type</th>
        <th>Status</th>
        <th>Log</th>
        <th>Created at(UTC)</th>
        <th>Updated at(UTC)</th>
        <th>Time spent(sec)</th>
    </tr>
    @foreach($tasks as $task)
        <tr valign="top">
            <td><a href="/testutil/sellercloud/updates-items?taskId={{$task->id}}">{{$task->id}}</a></td>
            <td>@switch($task->task_type)
                    @case(SynchronizeTask::TASK_SYNCHRONIZE_INNVOICE)
                        Invoices
                        @break
                    @case(SynchronizeTask::TASK_SYNCHRONIZE_ITEM)
                        Items
                        @break
                    @case(SynchronizeTask::TASK_SYNCHRONIZE_RECEIPTS)
                        Receipts
                        @break
                    @case(SynchronizeTask::TASK_SYNCHRONIZE_WAREHOUSE)
                        Warehouse
                        @break
                @endswitch
            </td>
            <td>@switch($task->status)
                    @case(SynchronizeTask::STATUS_NEW)
                        New
                        @break
                    @case(SynchronizeTask::STATUS_ERROR)
                        Done
                        @break
                    @case(SynchronizeTask::STATUS_DONE)
                        Done
                        @break
                    @case(SynchronizeTask::STATUS_IN_PROCESS)
                        In process
                        @break
                    @case(SynchronizeTask::STATUS_CANCELLED)
                        Cancelled
                        @break
                @endswitch
            </td>
            <td><?php dump(json_decode($task->log, true)); ?></td>
            <td>{{$task->created_at}}</td>
            <td>{{$task->updated_at}}</td>
            <td>
                <?php $diff = $task->updated_at->diffInSeconds($task->created_at); ?>
                <?php echo $diff; ?> sec
            </td>
        </tr>
    @endforeach
</table>
</body>
</html>
