@component('mail::message')
<p>Low account balance (Twilio).
</p>
Balance: {{ $balance }}USD
<br>
Environment: {{ $appEnv }}
<br>
{{ $appUrl }}
<br>
<br>
@endcomponent
