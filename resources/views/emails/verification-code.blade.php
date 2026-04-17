@component('mail::message')
<p><span class="name">{{$fullName}},</span></p>
<p>You are logged in with a new device. To confirm your identity, please enter this code:</p>
<br>
<div class="code">{{$code}}</div>
<br>
<br>
@endcomponent
