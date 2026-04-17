@component('mail::message')
<p><span class="name">{{ $fullName }},</span></p>
<p>We are glad to welcome you in the {{ $appName }}! To complete your registration flow for {{ $appUrl }}, please follow the link. <br>
    <a href="{{ $url }}">{{ $url }}</a>
</p>
<p>If you did not request the above email, ignore this message.</p>
@endcomponent
