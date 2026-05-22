@extends('emails.layout')
@section('content')
<h2>New Login to Your Account</h2>
<p>Hi {{ $user->name }}, a new login was detected on your GoShop account.</p>
<dl class="details">
    <dt>Login Time</dt>
    <dd>{{ $loginTime }}</dd>
    <dt>IP Address</dt>
    <dd>{{ $ip }}</dd>
    @if($userAgent)
    <dt>Device / Browser</dt>
    <dd>{{ $userAgent }}</dd>
    @endif
</dl>
<p class="text-muted">If this was you, you can ignore this email. If you did not log in, please change your password immediately.</p>
<p class="text-center">
    <a href="{{ route('profile.index') }}" class="btn">Manage Account</a>
</p>
@endsection
