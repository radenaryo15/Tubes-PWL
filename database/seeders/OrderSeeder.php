<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $customer = User::where('email', 'pelanggan@pesanku.id')->first();
        $admin = User::where('email', 'admin@pesanku.id')->first();
        $product = Product::where('slug', 'paket-ayam-geprek-sambal-korek')->first();

        if (! $customer || ! $product) {
            return;
        }

        $variant = ProductVariant::where('product_id', $product->id)
            ->where('name', 'Level 3 (Pedas Nampol)')
            ->first();

        $unitPrice = $product->price + ($variant?->additional_price ?? 0);
        $quantity = 2;
        $subtotal = $unitPrice * $quantity;

        $order = Order::updateOrCreate(
            ['order_number' => 'ORD-20261208-0001'],
            [
                'user_id' => $customer->id,
                'delivery_method' => 'delivery',
                'payment_method' => 'transfer',
                'payment_proof' => 'payments/bukti-0001.jpg',
                'payment_status' => 'verified',
                'total_amount' => $subtotal,
                'status' => 'diproses',
                'notes' => 'Jangan terlalu asin ya.',
                'verified_by' => $admin?->id,
                'verified_at' => now(),
            ]
        );

        OrderItem::updateOrCreate(
            [
                'order_id' => $order->id,
                'product_id' => $product->id,
                'product_variant_id' => $variant?->id,
            ],
            [
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'subtotal' => $subtotal,
            ]
        );
    }
}