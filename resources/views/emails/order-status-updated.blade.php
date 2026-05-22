@extends('emails.layout')
@section('content')
@php
    $statusColors = [
        'processing' => 'badge-blue',
        'shipped' => 'badge-indigo',
        'delivered' => 'badge-green',
        'cancelled' => 'badge-red',
    ];
    $icon = match ($statusLog->status) {
        'shipped' => '🚚',
        'delivered' => '✅',
        'cancelled' => '❌',
        default => '🔄',
    };
@endphp

<h2>{{ $icon }} Order Status Update</h2>
<p>Hi <strong>{{ $order->name ?? $order->user->name }}</strong>, your order status has been updated.</p>

<div class="text-center" style="margin:16px 0;">
    <span class="badge {{ $statusColors[$statusLog->status] ?? 'badge-blue' }}">
        {{ ucfirst($statusLog->status) }}
    </span>
</div>

<div class="details">
    <dl>
        <dt>Order Number</dt>
        <dd><span class="font-mono">{{ $order->order_number }}</span></dd>
        <dt>New Status</dt>
        <dd>{{ ucfirst($statusLog->status) }}</dd>
        @if($statusLog->notes)
        <dt>Notes</dt>
        <dd>{{ $statusLog->notes }}</dd>
        @endif
        <dt>Updated At</dt>
        <dd>{{ $statusLog->created_at->format('F d, Y \a\t g:i A') }}</dd>
    </dl>
</div>

<p class="text-center">
    <a href="{{ route('orders.show', $order) }}" class="btn">Track Order</a>
</p>
@endsection
