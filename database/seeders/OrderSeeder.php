<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatus;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::where('role', 'user')->get();
        $products = Product::all();

        $statusFlow = ['pending', 'processing', 'shipped', 'delivered'];

        $ordersData = [
            [
                'user_index' => 0,
                'items' => [1, 5, 9],
                'status' => 'delivered',
                'payment_method' => 'cod',
                'payment_status' => 'paid',
                'days_ago' => 25,
            ],
            [
                'user_index' => 1,
                'items' => [3, 12],
                'status' => 'shipped',
                'payment_method' => 'stripe',
                'payment_status' => 'paid',
                'days_ago' => 12,
            ],
            [
                'user_index' => 2,
                'items' => [2, 8, 15],
                'status' => 'processing',
                'payment_method' => 'paypal',
                'payment_status' => 'paid',
                'days_ago' => 5,
            ],
            [
                'user_index' => 3,
                'items' => [6],
                'status' => 'pending',
                'payment_method' => 'cod',
                'payment_status' => 'unpaid',
                'days_ago' => 1,
            ],
            [
                'user_index' => 0,
                'items' => [18, 22],
                'status' => 'delivered',
                'payment_method' => 'stripe',
                'payment_status' => 'paid',
                'days_ago' => 40,
            ],
            [
                'user_index' => 1,
                'items' => [7, 11, 20],
                'status' => 'cancelled',
                'payment_method' => 'paypal',
                'payment_status' => 'refunded',
                'days_ago' => 8,
            ],
        ];

        foreach ($ordersData as $data) {
            $user = $users->get($data['user_index']);
            $createdAt = now()->subDays($data['days_ago']);

            $total = 0;
            $itemRecords = [];
            foreach ($data['items'] as $pid) {
                $product = $products->firstWhere('id', $pid);
                if (!$product) continue;
                $qty = rand(1, 3);
                $subtotal = $product->price * $qty;
                $total += $subtotal;
                $itemRecords[] = [
                    'product_id' => $product->id,
                    'product' => $product,
                    'quantity' => $qty,
                    'price' => $product->price,
                    'subtotal' => $subtotal,
                ];
            }

            $order = Order::create([
                'user_id' => $user->id,
                'order_number' => 'ORD-' . strtoupper(substr(md5(uniqid()), 0, 10)),
                'subtotal' => $total,
                'discount' => 0,
                'total' => $total,
                'status' => $data['status'],
                'payment_method' => $data['payment_method'],
                'payment_status' => $data['payment_status'],
                'shipping_address' => $user->name . '\n' . rand(100, 999) . ' ' . ['Main St', 'Oak Ave', 'Pine Rd', 'Elm St'][array_rand(['Main St', 'Oak Ave', 'Pine Rd', 'Elm St'])] . '\n' . ['New York, NY 10001', 'Los Angeles, CA 90001', 'Chicago, IL 60601', 'Houston, TX 77001'][array_rand(['New York, NY 10001', 'Los Angeles, CA 90001', 'Chicago, IL 60601', 'Houston, TX 77001'])],
                'name' => $user->name,
                'email' => $user->email,
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);

            foreach ($itemRecords as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ]);
            }

            $statusIndex = array_search($data['status'], $statusFlow);
            if ($statusIndex === false) $statusIndex = 0;

            for ($s = 0; $s <= $statusIndex; $s++) {
                $daysFromStart = ($s / max($statusIndex, 1)) * $data['days_ago'];
                OrderStatus::create([
                    'order_id' => $order->id,
                    'status' => $statusFlow[$s],
                    'notes' => $s === 0 ? 'Order placed.' : ($s === $statusIndex ? 'Current status.' : "Order {$statusFlow[$s]}."),
                    'changed_by' => 1,
                    'created_at' => $createdAt->copy()->addDays((int) $daysFromStart),
                    'updated_at' => $createdAt->copy()->addDays((int) $daysFromStart),
                ]);
            }

            if ($data['status'] === 'cancelled') {
                OrderStatus::create([
                    'order_id' => $order->id,
                    'status' => 'cancelled',
                    'notes' => 'Order cancelled.',
                    'changed_by' => 1,
                    'created_at' => $createdAt->copy()->addHours(rand(1, 24)),
                    'updated_at' => $createdAt->copy()->addHours(rand(1, 24)),
                ]);
            }
        }

        $this->command->info('Orders seeded successfully.');
    }
}
