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
        @foreach($items as $payment)
            @include('xlsx.paymentContent', ['payment' => $payment])
        @endforeach
    </tbody>
</table>
