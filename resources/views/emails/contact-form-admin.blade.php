@extends('emails.layout')
@section('content')
<h2>New Contact Form Message</h2>
<p>A new message has been submitted via the contact form.</p>
<div class="details">
    <dl>
        <dt>Name</dt>
        <dd>{{ $name }}</dd>
        <dt>Email</dt>
        <dd>{{ $email }}</dd>
        <dt>Subject</dt>
        <dd>{{ $subject }}</dd>
        <dt>Message</dt>
        <dd style="font-weight:400;line-height:1.6;margin-top:4px;">{!! nl2br(e($messageContent)) !!}</dd>
    </dl>
</div>
@endsection
