<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Coupon;
use App\Models\Product;

class CartService
{
    public function getCartItems(int $userId)
    {
        return Cart::where('user_id', $userId)
            ->with('product.category')
            ->get();
    }

    public function getCartCount(int $userId): int
    {
        return Cart::where('user_id', $userId)->sum('quantity');
    }

    public function getCartSubtotal(int $userId): float
    {
        $items = $this->getCartItems($userId);

        return $items->sum(function ($item) {
            return $item->quantity * $item->product->price;
        });
    }

    public function getCartTotal(int $userId, ?string $couponCode = null): array
    {
        $subtotal = $this->getCartSubtotal($userId);
        $discount = 0;
        $coupon = null;

        if ($couponCode) {
            $coupon = Coupon::where('code', $couponCode)->first();
            if ($coupon && $coupon->isValid()) {
                $discount = $coupon->calculateDiscount($subtotal);
            }
        }

        return [
            'subtotal' => $subtotal,
            'discount' => $discount,
            'total' => max(0, $subtotal - $discount),
            'coupon' => $coupon,
        ];
    }

    public function addItem(int $userId, int $productId, int $quantity = 1): Cart
    {
        $product = Product::findOrFail($productId);

        if ($product->stock < $quantity) {
            throw new \InvalidArgumentException('Not enough stock available.');
        }

        $cartItem = Cart::where('user_id', $userId)
            ->where('product_id', $productId)
            ->first();

        if ($cartItem) {
            $newQty = $cartItem->quantity + $quantity;
            if ($product->stock < $newQty) {
                throw new \InvalidArgumentException('Not enough stock available.');
            }
            $cartItem->quantity = $newQty;
            $cartItem->save();
        } else {
            $cartItem = Cart::create([
                'user_id' => $userId,
                'product_id' => $productId,
                'quantity' => $quantity,
            ]);
        }

        return $cartItem;
    }

    public function updateQuantity(int $userId, int $cartId, int $quantity): Cart
    {
        if ($quantity <= 0) {
            throw new \InvalidArgumentException('Quantity must be at least 1.');
        }

        $cartItem = Cart::where('user_id', $userId)
            ->where('id', $cartId)
            ->firstOrFail();

        if ($cartItem->product->stock < $quantity) {
            throw new \InvalidArgumentException('Not enough stock available.');
        }

        $cartItem->quantity = $quantity;
        $cartItem->save();

        return $cartItem;
    }

    public function removeItem(int $userId, int $cartId): void
    {
        Cart::where('user_id', $userId)
            ->where('id', $cartId)
            ->delete();
    }

    public function clearCart(int $userId): void
    {
        Cart::where('user_id', $userId)->delete();
    }

    public function applyCoupon(int $userId, string $code): ?Coupon
    {
        $subtotal = $this->getCartSubtotal($userId);
        $coupon = Coupon::where('code', $code)->first();

        if (!$coupon || !$coupon->isValid()) {
            return null;
        }

        if ($coupon->min_order_amount && $subtotal < $coupon->min_order_amount) {
            return null;
        }

        return $coupon;
    }
}
