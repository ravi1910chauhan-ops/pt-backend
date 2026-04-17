@component('mail::message')
<p><span class="name">{{ $fullName }},</span></p>
<p>An email address change has been requested on your account. <br>
    Please click the following link to confirm the email address change <br>
    <a href="{{ $url }}">{{ $url }}</a>
</p>
<p>If you did not request the above email, ignore this message.</p>
@endcomponent
