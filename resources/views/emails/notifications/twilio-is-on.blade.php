@component('mail::message')
<p>Account balance is OK (Twilio).
</p>
Balance: {{ $balance }}USD
<br>
Environment: {{ $appEnv }}
<br>
{{ $appUrl }}
<br>
<br>
@endcomponent
