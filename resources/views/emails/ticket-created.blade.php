@component('mail::message')
<p><span class="name">{{ $fullName }},</span></p>
<p>A new ticket <a href="{{ $url }}">{{ $ticketId }}</a> is waiting for your reply.</p>

<p>Title: {{ $ticketTitle }}</p>

<p>Thank you.</p>
@endcomponent
