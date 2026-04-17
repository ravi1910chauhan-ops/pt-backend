@component('mail::message')
<p><span class="name">{{ $fullName }},</span></p>
<p>Your password has been changed. If you do not remember changing your password or have any questions,
    please reach out to {{ $supportEmail }}.
</p>
<br>
<br>
@endcomponent
