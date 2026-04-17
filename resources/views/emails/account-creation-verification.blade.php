@component('mail::message')
<p><span class="name">{{ $fullName }},</span></p>
<p>Your account in the {{ $appName }} is created.<br>
    To confirm your email, please follow the link. <br>
    <a href="{{ $url }}">{{ $url }}</a>
</p>
<p>Looking forward to fruitful cooperation!</p>
@endcomponent
