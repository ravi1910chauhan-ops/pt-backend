@component('mail::message')
<p><span class="name">{{ $fullName }},</span></p>
<p>An email address change has been requested on your account. <br>
    New email is <span class="linkAsText">{{ $newEmail }}</span>
</p>
<p>If this is a mistake, please contact admin {{ $supportEmail }}.</p>
@endcomponent
