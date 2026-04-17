@php
    $geoService = new \App\Services\Geo\GeoService();
@endphp
<table>
    <thead>
    <tr>
        <th>Created date</th>
        <th>Status</th>
        <th>Buyer ID</th>
        <th>Buyer</th>
        <th>Type</th>
        <th>Check number</th>
        <th>Amount</th>
        @if($payment->type == \App\Models\Payment\Payment::TYPE_ECHECK)
            <th>Pay to</th>
            <th>E-Check email</th>
            <th>Memo</th>
        @endif
        @if($payment->type == \App\Models\Payment\Payment::TYPE_ACH)
            <th>ACH Account number</th>
            <th>Routing number</th>
            <th>ACH Type</th>
            <th>ACH Account holder</th>
        @endif
    </tr>
    </thead>
    <tbody>
        <tr>
            <td>{{ date('m/d/Y h:i A', $geoService->getUserTimestamp(strtotime($payment->created_at))) }}</td>
            <td>{{ \App\Models\Payment\Payment::getStatusName($payment->status) }}</td>
            <td>{{ $payment->user ? $payment->user->uid : '' }}</td>
            <td>{{ $payment->user ? $payment->user->fullName() : '' }}</td>
            <td>{{ \App\Models\Payment\Payment::getTypeName($payment->type) }}</td>
            <td>{{ $payment->check_number }}</td>
            <td>{{ round((float)$payment->amount, 2) }}</td>
            @if($payment->type == \App\Models\Payment\Payment::TYPE_ECHECK)
                <td>{{ $payment->payto_fullname }}</td>
                <td>{{ $payment->echeck_email }}</td>
                <td>{{ $payment->memo }}</td>
            @endif
            @if($payment->type == \App\Models\Payment\Payment::TYPE_ACH)
                <td>{{ $payment->ach }}</td>
                <td>{{ $payment->routing_number }}</td>
                <td>{{ $payment->getAchTypeName() }}</td>
                <td>{{ $payment->ach_name }}</td>
            @endif
        </tr>
    </tbody>
</table>
