@extends('emails.layout')
@section('content')
<h2>Reset Your Password</h2>
<p>Hi {{ $user->name }}, we received a request to reset your GoShop account password.</p>
<p class="text-center">
    <a href="{{ $resetUrl }}" class="btn">Reset Password</a>
</p>
<p class="text-muted text-center">This link will expire in {{ $count }} minutes.</p>
<hr>
<p class="text-muted">If you did not request a password reset, no further action is required. Your account is safe.</p>
@endsection
