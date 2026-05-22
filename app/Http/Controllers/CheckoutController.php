<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Mail\OrderConfirmation;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatus;
use App\Services\CartService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class CheckoutController extends Controller
{
    public function index()
    {
        $cartService = app(CartService::class);
        $cartItems = $cartService->getCartItems(auth()->id());

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $totals = $cartService->getCartTotal(auth()->id());

        return view('frontend.checkout.index', compact('cartItems', 'totals'));
    }

    public function store(CheckoutRequest $request)
    {
        $cartService = app(CartService::class);
        $cartItems = $cartService->getCartItems(auth()->id());

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        foreach ($cartItems as $item) {
            if ($item->product->stock < $item->quantity) {
                return redirect()->back()->with('error', "Not enough stock for {$item->product->name}.");
            }
        }

        $totals = $cartService->getCartTotal(auth()->id(), $request->coupon_code);

        $order = DB::transaction(function () use ($request, $cartItems, $totals, $cartService) {
            $coupon = null;
            if ($request->coupon_code) {
                $coupon = Coupon::where('code', $request->coupon_code)->first();
                if ($coupon && $totals['coupon']) {
                    $coupon->increment('used_count');
                }
            }

            $order = Order::create([
                'user_id' => auth()->id(),
                'coupon_id' => $coupon?->id,
                'subtotal' => $totals['subtotal'],
                'discount' => $totals['discount'],
                'total' => $totals['total'],
                'status' => 'pending',
                'payment_method' => $request->payment_method,
                'payment_status' => $request->payment_method === 'cod' ? 'unpaid' : 'pending',
                'shipping_address' => $request->shipping_address,
                'phone' => $request->phone,
                'email' => $request->email ?? auth()->user()->email,
                'name' => $request->name ?? auth()->user()->name,
            ]);

            foreach ($cartItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'price' => $item->product->price,
                ]);

                $item->product->decrement('stock', $item->quantity);
            }

            OrderStatus::create([
                'order_id' => $order->id,
                'status' => 'pending',
                'notes' => 'Order placed successfully.',
                'changed_by' => auth()->id(),
            ]);

            $cartService->clearCart(auth()->id());

            return $order;
        });

        Mail::to($order->email)->queue(new OrderConfirmation($order));

        return redirect()->route('orders.success', $order)->with('success', 'Order placed successfully! Your order number is ' . $order->order_number);
    }
}
