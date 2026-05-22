@extends('emails.layout')
@section('content')
<h2>Order Confirmed!</h2>
<p>Thank you for your purchase, <strong>{{ $order->name ?? $order->user->name }}</strong>. Your order has been placed successfully.</p>

<div class="details">
    <dl>
        <dt>Order Number</dt>
        <dd><span class="font-mono">{{ $order->order_number }}</span></dd>
        <dt>Order Date</dt>
        <dd>{{ $order->created_at->format('F d, Y \a\t g:i A') }}</dd>
        <dt>Payment Method</dt>
        <dd>{{ ucfirst($order->payment_method) }}</dd>
        <dt>Shipping Address</dt>
        <dd>{{ $order->shipping_address }}</dd>
    </dl>
</div>

<h3 style="font-size:16px;margin:20px 0 12px;color:#0F172A;">Items Ordered</h3>
<table style="width:100%;border-collapse:collapse;font-size:14px;">
    <thead>
        <tr style="border-bottom:2px solid #e2e8f0;">
            <th style="text-align:left;padding:8px 4px;color:#64748b;font-size:12px;text-transform:uppercase;">Product</th>
            <th style="text-align:center;padding:8px 4px;color:#64748b;font-size:12px;text-transform:uppercase;">Qty</th>
            <th style="text-align:right;padding:8px 4px;color:#64748b;font-size:12px;text-transform:uppercase;">Price</th>
        </tr>
    </thead>
    <tbody>
        @foreach($order->items as $item)
        <tr style="border-bottom:1px solid #f1f5f9;">
            <td style="padding:10px 4px;color:#0F172A;font-weight:600;">{{ $item->product->name }}</td>
            <td style="text-align:center;padding:10px 4px;color:#64748b;">{{ $item->quantity }}</td>
            <td style="text-align:right;padding:10px 4px;color:#0F172A;font-weight:600;">${{ number_format($item->quantity * $item->price, 2) }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<hr>
<div style="text-align:right;font-size:15px;">
    @if($order->subtotal)
    <p style="margin:4px 0;color:#64748b;">Subtotal: <strong style="color:#0F172A;">${{ number_format($order->subtotal, 2) }}</strong></p>
    @endif
    @if($order->discount > 0)
    <p style="margin:4px 0;color:#64748b;">Discount: <strong style="color:#e11d48;">-${{ number_format($order->discount, 2) }}</strong></p>
    @endif
    <p style="margin:8px 0 0;font-size:20px;color:#0F172A;font-weight:800;">Total: ${{ number_format($order->total, 2) }}</p>
</div>

<p class="text-center" style="margin-top:24px;">
    <a href="{{ route('orders.show', $order) }}" class="btn">View Order</a>
</p>
@endsection
