@extends('emails.layout')
@section('content')
<h2>We Received Your Message!</h2>
<p>Thank you for reaching out, <strong>{{ $name }}</strong>. We have received your message and will get back to you within 24 hours.</p>
<div class="details">
    <dl>
        <dt>Subject</dt>
        <dd>{{ $subject }}</dd>
        <dt>Your Message</dt>
        <dd style="font-weight:400;line-height:1.6;margin-top:4px;">{!! nl2br(e($messageContent)) !!}</dd>
    </dl>
</div>
<p class="text-muted">If you have an urgent matter, please call us directly or reply to this email.</p>
@endsection
