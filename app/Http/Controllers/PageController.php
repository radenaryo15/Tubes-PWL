<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\StockLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PageController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::orderBy('name')->get();

        $productsQuery = Product::with(['category', 'variants'])
            ->where('is_active', true);

        if ($request->filled('category')) {
            $productsQuery->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        $products = $productsQuery->latest()->get();

        return view('home', compact('categories', 'products'));
    }

    public function about(): View
    {
        return view('about');
    }

    public function orders(): View
    {
        $query = Order::with(['user', 'verifier', 'items.product', 'items.variant'])->latest();

        if (Auth::check() && Auth::user()->role === 'pelanggan') {
            $query->where('user_id', Auth::id());
        }

        $orders = $query->get();

        return view('orders', compact('orders'));
    }

    public function storeOrder(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'product_variant_id' => ['nullable', 'exists:product_variants,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'delivery_method' => ['required', 'string', 'max:50'],
            'payment_method' => ['required', 'string', 'max:50'],
            'notes' => ['nullable', 'string'],
        ]);

        $user = Auth::user() ?? User::where('role', 'pelanggan')->first() ?? User::first();

        if (! $user) {
            return back()->with('error', 'Data user belum tersedia. Jalankan php artisan db:seed.');
        }

        $product = Product::findOrFail($validated['product_id']);
        $qty = (int) $validated['quantity'];

        if ((int) $product->stock < $qty) {
            return back()->with('error', "Stok {$product->name} tidak mencukupi (sisa {$product->stock}).");
        }

        $variant = null;
        $additionalPrice = 0;

        if (! empty($validated['product_variant_id'])) {
            $variant = ProductVariant::where('id', $validated['product_variant_id'])
                ->where('product_id', $product->id)
                ->first();

            if ($variant) {
                if ((int) $variant->stock < $qty) {
                    return back()->with('error', "Stok varian {$variant->name} tidak mencukupi (sisa {$variant->stock}).");
                }
                $additionalPrice = (int) $variant->additional_price;
            }
        }

        DB::transaction(function () use ($user, $product, $variant, $qty, $additionalPrice, $validated) {
            $unitPrice = (int) $product->price + $additionalPrice;
            $subtotal = $unitPrice * $qty;
            $orderNumber = 'ORD-' . now()->format('YmdHis') . '-' . random_int(100, 999);

            $order = Order::create([
                'order_number' => $orderNumber,
                'user_id' => $user->id,
                'delivery_method' => $validated['delivery_method'],
                'payment_method' => $validated['payment_method'],
                'payment_status' => 'pending',
                'total_amount' => $subtotal,
                'status' => 'menunggu',
                'notes' => $validated['notes'] ?? null,
            ]);

            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'product_variant_id' => $variant?->id,
                'quantity' => $qty,
                'unit_price' => $unitPrice,
                'subtotal' => $subtotal,
            ]);

            $product->decrement('stock', $qty);
            if ($variant) {
                $variant->decrement('stock', $qty);
            }

            StockLog::create([
                'product_id' => $product->id,
                'product_variant_id' => $variant?->id,
                'user_id' => $user->id,
                'quantity_change' => -$qty,
                'reason' => "Pesanan {$orderNumber}",
            ]);
        });

        return redirect()->route('web.orders')->with('success', 'Pesanan berhasil dibuat! Stok produk dan riwayat stok otomatis terbarui.');
    }

    public function verifyOrder(Order $order): RedirectResponse
    {
        $admin = Auth::user() && Auth::user()->role === 'admin'
            ? Auth::user()
            : User::where('role', 'admin')->first();

        $order->update([
            'payment_status' => 'verified',
            'status' => 'diproses',
            'verified_by' => $admin?->id,
            'verified_at' => now(),
        ]);

        return back()->with('success', "Pesanan {$order->order_number} berhasil diverifikasi dan sedang diproses.");
    }

    public function completeOrder(Order $order): RedirectResponse
    {
        $order->update([
            'status' => 'selesai',
        ]);

        return back()->with('success', "Pesanan {$order->order_number} telah selesai.");
    }

    public function adminProducts(): View
    {
        $categories = Category::orderBy('name')->get();
        $products = Product::with(['category', 'variants'])->latest()->get();
        $stockLogs = StockLog::with(['product', 'variant', 'user'])->latest()->take(15)->get();

        return view('admin.products', compact('categories', 'products', 'stockLogs'));
    }

    public function storeProduct(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'integer', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'variant_name' => ['nullable', 'string', 'max:100'],
            'variant_price' => ['nullable', 'integer', 'min:0'],
        ]);

        DB::transaction(function () use ($validated) {
            $baseSlug = Str::slug($validated['name']);
            $slug = $baseSlug;
            $counter = 1;

            while (Product::where('slug', $slug)->exists()) {
                $slug = $baseSlug . '-' . $counter++;
            }

            $product = Product::create([
                'category_id' => $validated['category_id'],
                'name' => $validated['name'],
                'slug' => $slug,
                'description' => $validated['description'] ?? null,
                'price' => $validated['price'],
                'stock' => $validated['stock'],
                'is_active' => true,
            ]);

            if (! empty($validated['variant_name'])) {
                $product->variants()->create([
                    'name' => $validated['variant_name'],
                    'additional_price' => $validated['variant_price'] ?? 0,
                    'stock' => $validated['stock'],
                ]);
            }

            if ((int) $validated['stock'] > 0) {
                $admin = Auth::user() ?? User::where('role', 'admin')->first();
                StockLog::create([
                    'product_id' => $product->id,
                    'product_variant_id' => null,
                    'user_id' => $admin?->id,
                    'quantity_change' => (int) $validated['stock'],
                    'reason' => 'Stok awal produk baru',
                ]);
            }
        });

        return back()->with('success', 'Menu baru berhasil ditambahkan!');
    }

    public function restockProduct(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'add_stock' => ['required', 'integer', 'min:1'],
        ]);

        $addStock = (int) $validated['add_stock'];
        $admin = Auth::user() ?? User::where('role', 'admin')->first();

        DB::transaction(function () use ($product, $addStock, $admin) {
            $product->increment('stock', $addStock);

            StockLog::create([
                'product_id' => $product->id,
                'product_variant_id' => null,
                'user_id' => $admin?->id,
                'quantity_change' => $addStock,
                'reason' => 'Restock menu oleh Admin',
            ]);
        });

        return back()->with('success', "Stok {$product->name} berhasil ditambah +{$addStock}.");
    }

public function registerForm(): View
    {
        return view('register');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string'],
            'role' => ['required', 'in:pelanggan,admin'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('web.home')->with('success', "Akun {$user->role} berhasil dibuat! Selamat datang, {$user->name}.");
    }

    public function loginForm(): View
    {
        $demoUsers = User::orderBy('id')->get();

        return view('login', compact('demoUsers'));
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()->route('web.home')->with('success', 'Selamat datang, ' . Auth::user()->name . '!');
        }

        return back()->with('error', 'Email atau password tidak sesuai.');
    }

    public function quickLogin(Request $request, User $user): RedirectResponse
    {
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('web.home')->with('success', "Berhasil masuk sebagai {$user->name} ({$user->role}).");
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('web.home')->with('success', 'Anda telah keluar.');
    }
}