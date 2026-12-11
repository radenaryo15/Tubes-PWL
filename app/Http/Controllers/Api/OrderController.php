<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\StockLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Order::with(['user', 'verifier', 'items.product', 'items.variant']);

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        $orders = $query->latest()->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar pesanan berhasil diambil.',
            'data' => $orders,
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $order = Order::with(['user', 'verifier', 'items.product', 'items.variant'])->find($id);

        if (! $order) {
            return response()->json([
                'success' => false,
                'message' => 'Pesanan tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail pesanan berhasil diambil.',
            'data' => $order,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'delivery_method' => ['required', 'string', 'max:50'],
            'payment_method' => ['required', 'string', 'max:50'],
            'payment_proof' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.product_variant_id' => ['nullable', 'exists:product_variants,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ]);

        $order = DB::transaction(function () use ($validated, $request) {
            $totalAmount = 0;
            $preparedItems = [];

            foreach ($validated['items'] as $itemInput) {
                $product = Product::lockForUpdate()->findOrFail($itemInput['product_id']);
                $qty = (int) $itemInput['quantity'];

                if ((int) $product->stock < $qty) {
                    throw ValidationException::withMessages([
                        'items' => ["Stok produk {$product->name} tidak mencukupi (sisa {$product->stock})."],
                    ]);
                }

                $variant = null;
                $additionalPrice = 0;

                if (! empty($itemInput['product_variant_id'])) {
                    $variant = ProductVariant::lockForUpdate()->findOrFail($itemInput['product_variant_id']);

                    if ((int) $variant->product_id !== (int) $product->id) {
                        throw ValidationException::withMessages([
                            'items' => ["Varian {$variant->name} tidak sesuai dengan produk {$product->name}."],
                        ]);
                    }

                    if ((int) $variant->stock < $qty) {
                        throw ValidationException::withMessages([
                            'items' => ["Stok varian {$variant->name} tidak mencukupi (sisa {$variant->stock})."],
                        ]);
                    }

                    $additionalPrice = (int) $variant->additional_price;
                }

                $unitPrice = (int) $product->price + $additionalPrice;
                $subtotal = $unitPrice * $qty;
                $totalAmount += $subtotal;

                $preparedItems[] = [
                    'product' => $product,
                    'variant' => $variant,
                    'quantity' => $qty,
                    'unit_price' => $unitPrice,
                    'subtotal' => $subtotal,
                ];
            }

            $orderNumber = 'ORD-' . now()->format('YmdHis') . '-' . random_int(100, 999);

            $order = Order::create([
                'order_number' => $orderNumber,
                'user_id' => $validated['user_id'],
                'delivery_method' => $validated['delivery_method'],
                'payment_method' => $validated['payment_method'],
                'payment_proof' => $validated['payment_proof'] ?? null,
                'payment_status' => 'pending',
                'total_amount' => $totalAmount,
                'status' => 'menunggu',
                'notes' => $validated['notes'] ?? null,
                'verified_by' => null,
                'verified_at' => null,
            ]);

            foreach ($preparedItems as $row) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $row['product']->id,
                    'product_variant_id' => $row['variant']?->id,
                    'quantity' => $row['quantity'],
                    'unit_price' => $row['unit_price'],
                    'subtotal' => $row['subtotal'],
                ]);

                $row['product']->decrement('stock', $row['quantity']);

                if ($row['variant']) {
                    $row['variant']->decrement('stock', $row['quantity']);
                }

                StockLog::create([
                    'product_id' => $row['product']->id,
                    'product_variant_id' => $row['variant']?->id,
                    'user_id' => $request->user()?->id ?? $validated['user_id'],
                    'quantity_change' => -$row['quantity'],
                    'reason' => "Pesanan {$order->order_number}",
                ]);
            }

            return $order->load(['user', 'items.product', 'items.variant']);
        });

        return response()->json([
            'success' => true,
            'message' => 'Pesanan berhasil dibuat.',
            'data' => $order,
        ], 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $order = Order::find($id);

        if (! $order) {
            return response()->json([
                'success' => false,
                'message' => 'Pesanan tidak ditemukan.',
            ], 404);
        }

        $validated = $request->validate([
            'status' => ['nullable', 'string', 'max:50'],
            'payment_status' => ['nullable', 'string', 'max:50'],
            'payment_proof' => ['nullable', 'string', 'max:255'],
            'verified_by' => ['nullable', 'exists:users,id'],
            'notes' => ['nullable', 'string'],
        ]);

        if (array_key_exists('payment_status', $validated) && $validated['payment_status'] === 'verified') {
            $validated['verified_by'] = $validated['verified_by'] ?? $request->user()?->id;
            $validated['verified_at'] = now();
        }

        $order->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Status pesanan berhasil diperbarui.',
            'data' => $order->fresh(['user', 'verifier', 'items.product', 'items.variant']),
        ]);
    }

    public function destroy(Request $request, int $id): JsonResponse
    {
        $order = Order::with('items')->find($id);

        if (! $order) {
            return response()->json([
                'success' => false,
                'message' => 'Pesanan tidak ditemukan.',
            ], 404);
        }

        DB::transaction(function () use ($order, $request) {
            foreach ($order->items as $item) {
                $product = Product::find($item->product_id);
                if ($product) {
                    $product->increment('stock', $item->quantity);
                }

                if ($item->product_variant_id) {
                    $variant = ProductVariant::find($item->product_variant_id);
                    if ($variant) {
                        $variant->increment('stock', $item->quantity);
                    }
                }

                StockLog::create([
                    'product_id' => $item->product_id,
                    'product_variant_id' => $item->product_variant_id,
                    'user_id' => $request->user()?->id,
                    'quantity_change' => (int) $item->quantity,
                    'reason' => "Pembatalan/hapus pesanan {$order->order_number}",
                ]);
            }

            $order->delete();
        });

        return response()->json([
            'success' => true,
            'message' => 'Pesanan berhasil dihapus dan stok dikembalikan.',
        ]);
    }
}