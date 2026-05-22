@extends('emails.layout')
@section('content')
<h2>Welcome to GoShop, {{ $user->name }}!</h2>
<p>Thank you for creating an account. Please verify your email address to get started.</p>
<p class="text-center">
    <a href="{{ $verificationUrl }}" class="btn">Verify Email Address</a>
</p>
<p class="text-muted text-center">This link will expire in 60 minutes.</p>
<hr>
<p class="text-muted">If you did not create an account, no further action is required.</p>
@endsection
