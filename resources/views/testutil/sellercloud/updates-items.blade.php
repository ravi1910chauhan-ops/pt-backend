@php use App\Models\Synchronize\SynchronizeLog;use App\Models\Synchronize\SynchronizeTask; @endphp

<html>
<body>
<table border="1" cellpadding="10" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>EntityId</th>
        <th>Entity Type</th>
        <th>Status</th>
        <th>Info</th>
        <th>Api data</th>
        <th>Created at(UTC)</th>
        <th>Updated at(UTC)</th>
    </tr>
    @foreach($items as $item)
        <tr valign="top">
            <td>{{$item->id}}</td>
            <td>{{$item->entity_id}}</td>
            <td>@switch($item->entity_type)
                    @case(SynchronizeLog::ENTITY_TYPE_RECEIPT)
                        Receipt
                        @break
                    @case(SynchronizeLog::ENTITY_TYPE_ITEM)
                        Items
                        @break
                    @case(SynchronizeLog::ENTITY_TYPE_INVOICE)
                        Invoices
                        @break
                    @case(SynchronizeLog::ENTITY_TYPE_WAREHOUSE)
                        Warehouse
                        @break
                @endswitch
            </td>
            <td>@switch($item->status)
                    @case(SynchronizeLog::STATUS_SUCCESS)
                        Success
                        @break
                    @case(SynchronizeLog::STATUS_ERROR)
                        Error
                        @break
                    @case(SynchronizeLog::STATUS_WARNING)
                        Warning
                        @break
                @endswitch
            </td>
            <td >
                    <?php dump(json_decode($item->info, true)); ?>
                Stack trace: <br/>
                    <?php dump($item->stack_trace); ?>
            </td>
            <td><?php
                    $apiData = json_decode($item->api_data, true);
                    if (!empty($apiData)) {
                        foreach ($apiData as $apiItem) {
                            $statusColor = ($apiItem['status'] == 200 || $apiItem['status'] == 201) ? 'green' : 'red';
                            echo "<div style='width:300px; overflow-wrap: break-word;font-weight:bold'>" . $apiItem['method'] . ' ' . $apiItem['url'] . '</b> - ';
                            echo "Status: <span style='color:" . $statusColor . "'>" . $apiItem['status'] . "</span></div><br/>";
                            echo "Request: ";
                            dump(json_decode($apiItem['request'], true));
                            echo "Response:";
                            dump(json_decode($apiItem['response'], true));
                            echo "<br/><hr/>";
                        }
                    }
                    ?></td>
{{--            <td><?= $apiItem['response']; ?>--}}
            </td>
            <td>{{$item->created_at}}</td>
            <td>{{$item->updated_at}}</td>
        </tr>
    @endforeach
</table>
</body>
</html>
