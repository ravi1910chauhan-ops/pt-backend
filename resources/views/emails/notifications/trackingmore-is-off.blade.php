@component('mail::message')
<p>Requests limit exceeded (Trackingmore).
</p>
Limit: {{ $limit }}
<br>
Environment: {{ $appEnv }}
<br>
{{ $appUrl }}
<br>
<br>
@endcomponent
