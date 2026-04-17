@component('mail::message')
<p><span class="name">{{ $fullName }},</span></p>
<p>Your ticket <a href="{{ $url }}">{{ $ticketId }}</a> has a new reply.</p>

<p>Title: {{ $ticketTitle }}</p>

<p>Thank you.</p>
@endcomponent
