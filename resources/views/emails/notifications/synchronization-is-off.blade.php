@component('mail::message')
<p>Sellercloud synchronization was not created in the last hour.
</p>
Environment: {{ $appEnv }}
<br>
{{ $appUrl }}
<br>
<br>
@endcomponent
