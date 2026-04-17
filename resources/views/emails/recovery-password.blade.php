@component('mail::message')
<p><span class="name">{{ $fullName }},</span></p>
<p>You have requested a new password. Please click the link to reset your password. <br>
    <a href="{{ $url }}">{{ $url }}</a>
</p>
<br>
<br>
@endcomponent
