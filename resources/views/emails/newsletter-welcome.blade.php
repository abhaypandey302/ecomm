@extends('emails.layout')
@section('content')
<h2>Welcome to the Club!</h2>
<p>Thanks for subscribing to the GoShop newsletter{{ $subscriber->name ? ', ' . $subscriber->name : '' }}!</p>

<div style="background:linear-gradient(135deg,#ecfdf5,#d1fae5);border-radius:16px;padding:24px;text-align:center;margin:20px 0;">
    <p style="font-size:14px;color:#065f46;margin:0 0 8px;text-transform:uppercase;letter-spacing:1px;font-weight:600;">Your Exclusive Offer</p>
    <p style="font-size:36px;font-weight:900;color:#059669;margin:0;">10% OFF</p>
    <p style="font-size:14px;color:#065f46;margin:8px 0 0;">Use code <strong style="font-family:monospace;background:#fff;padding:4px 12px;border-radius:8px;">WELCOME10</strong> on your first order</p>
</div>

<p>Stay tuned for exclusive deals, new arrivals, and early access drops delivered straight to your inbox.</p>
<p class="text-muted">
    If you wish to unsubscribe, <a href="{{ route('newsletter.unsubscribe', $subscriber->token) }}">click here</a>.
</p>
@endsection
