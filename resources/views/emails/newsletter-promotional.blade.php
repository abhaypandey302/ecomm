@extends('emails.layout')
@section('content')
<h2>{{ $subjectLine }}</h2>
<div style="line-height:1.8;">
    {!! nl2br(e($bodyContent)) !!}
</div>
<hr>
<p class="text-muted text-center">
    You are receiving this email because you subscribed to the GoShop newsletter.
    <br>
    <a href="{{ route('newsletter.unsubscribe', $subscriber->token) }}">Unsubscribe</a> at any time.
</p>
@endsection
@php $unsubscribeUrl = route('newsletter.unsubscribe', $subscriber->token); @endphp
