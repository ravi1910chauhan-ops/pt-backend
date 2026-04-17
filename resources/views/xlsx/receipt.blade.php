@php
    $geoService = new \App\Services\Geo\GeoService();
@endphp
<table>
    <thead>
    <tr>
        <th>Receipt ID</th>
        <th>Buyer ID</th>
        <th>Verified</th>
        <th>Type</th>
        <th>Delivery</th>
        <th>Tracking number</th>
        <th>Total SKUs Count</th>
        <th>Total Items q-ty</th>
        <th>Notes</th>
        <th>Created</th>
        <th>Created by</th>
        <th>SKU</th>
        <th>UPC</th>
        <th>Title</th>
        <th>Q-ty</th>
        <th>Calculated cost</th>
    </tr>
    </thead>
    <tbody>
        @foreach($receipts as $receipt)
            {{ $trackingNumbers = implode(', ', $receipt->trackingNumbers()->pluck('tracking_number')->toArray()) }};
            @if($receipt->items)
                <tr>
                    @foreach($receipt->items as $item)
                        <td>{{ $receipt->id }}</td>
                        <td>{{ $receipt->buyer ? (int)$receipt->buyer->uid : 0 }}</td>
                        <td>{{ $receipt->status === \App\Models\Receipt\Receipt::STATUS_VERIFIED ? 1 : 0 }}</td>
                        <td>{{ $receipt->getTypeName() }}</td>
                        <td>{{ $receipt->getDeliveryMethodName() }}</td>
                        <td>{{ $trackingNumbers }}</td>
                        <td>{{ $receipt->getItemsCount() }}</td>
                        <td>{{ $receipt->getReceivedItemsQuantity() }}</td>
                        <td>{{ $receipt->notes }}</td>
                        <td>{{ date('m/d/Y h:i A', $geoService->getUserTimestamp(strtotime($receipt->created_at))) }}</td>
                        <td>{{ $receipt->createdUser->uid }}</td>
                        <td>{{ $item->item->sku }}</td>
                        <td>{{ $item->item->upc }}</td>
                        <td>{{ $item->item->title }}</td>
                        <td>{{ $item->received_qty}}</td>
                        <td>{{ $item->total_cost }}</td>
                    @endforeach
                </tr>
            @endif
        @endforeach
    </tbody>
</table>
