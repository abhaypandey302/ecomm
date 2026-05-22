<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cartService = app(CartService::class);
        $cartItems = $cartService->getCartItems(auth()->id());
        $totals = $cartService->getCartTotal(auth()->id());

        return view('frontend.cart.index', compact('cartItems', 'totals'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['nullable', 'integer', 'min:1'],
        ]);

        $product = Product::findOrFail($request->product_id);
        $quantity = min($request->integer('quantity', 1), $product->stock);

        if ($quantity < 1) {
            return redirect()->back()->with('error', 'This product is out of stock.');
        }

        try {
            app(CartService::class)->addItem(auth()->id(), $request->product_id, $quantity);

            return redirect()->back()->with('success', 'Product added to cart.');
        } catch (\InvalidArgumentException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function update(Request $request, $cart)
    {
        $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        try {
            app(CartService::class)->updateQuantity(auth()->id(), (int) $cart, $request->quantity);

            return redirect()->back()->with('success', 'Cart updated.');
        } catch (\InvalidArgumentException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function destroy($cart)
    {
        app(CartService::class)->removeItem(auth()->id(), (int) $cart);

        return redirect()->back()->with('success', 'Item removed from cart.');
    }
}
