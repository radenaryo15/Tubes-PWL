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
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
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

    public function dashboard(): View|RedirectResponse
    {
        if (! Auth::check()) {
            return redirect()->route('web.login')->with('error', 'Silakan login sebagai admin terlebih dahulu.');
        }

        if (Auth::user()->role !== 'admin') {
            return redirect()->route('web.home')->with('error', 'Halaman Dashboard hanya dapat diakses oleh Admin.');
        }
        
        $totalProducts = Product::count();
        $totalOrders = Order::count();
        $pendingOrders = Order::where('payment_status', 'pending')->count();
        $totalRevenue = Order::where('payment_status', 'verified')->sum('total_amount');
        $totalUsers = User::count();

        $recentOrders = Order::with(['user', 'items.product'])
            ->latest()
            ->take(5)
            ->get();

        $lowStockProducts = Product::with('category')
            ->where('stock', '<=', 15)
            ->orderBy('stock')
            ->get();

        return view('dashboard', compact(
            'totalProducts',
            'totalOrders',
            'pendingOrders',
            'totalRevenue',
            'totalUsers',
            'recentOrders',
            'lowStockProducts'
        ));
    }

    public function about(): View
    {
        return view('about');
    }

    // ==================== PESANAN ====================

            public function orders(Request $request): View|RedirectResponse
    {
        if (! Auth::check()) {
            return redirect()->route('web.login')->with('error', 'Silakan login terlebih dahulu untuk melihat pesanan dan riwayat orderan.');
        }

        $search = trim((string) $request->query('search', ''));
        $statusFilter = (string) $request->query('status', '');
        if (! in_array($statusFilter, ['', 'menunggu', 'diproses', 'selesai', 'dibatalkan'], true)) {
            $statusFilter = '';
        }

        $tab = $request->query('tab', 'aktif');
        if (! in_array($tab, ['aktif', 'riwayat', 'semua'], true)) {
            $tab = 'aktif';
        }

        if ($statusFilter !== '') {
            $tab = in_array($statusFilter, ['menunggu', 'diproses'], true) ? 'aktif' : 'riwayat';
        }

        $scopeQuery = Order::query();
        if (Auth::user()->role === 'pelanggan') {
            $scopeQuery->where('user_id', Auth::id());
        }

        $aktifCount = (clone $scopeQuery)->whereIn('status', ['menunggu', 'diproses'])->count();
        $riwayatCount = (clone $scopeQuery)->whereIn('status', ['selesai', 'dibatalkan'])->count();
        $semuaCount = (clone $scopeQuery)->count();

        $ordersQuery = (clone $scopeQuery)
            ->with(['user', 'verifier', 'items.product', 'items.variant'])
            ->latest();

        if ($statusFilter !== '') {
            $ordersQuery->where('status', $statusFilter);
        } elseif ($tab === 'aktif') {
            $ordersQuery->whereIn('status', ['menunggu', 'diproses']);
        } elseif ($tab === 'riwayat') {
            $ordersQuery->whereIn('status', ['selesai', 'dibatalkan']);
        }

        if ($search !== '') {
            $ordersQuery->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($uq) use ($search) {
                        $uq->where('name', 'like', "%{$search}%");
                    });
            });
        }

        $orders = $ordersQuery->get();

        return view('orders', compact(
            'orders',
            'tab',
            'search',
            'statusFilter',
            'aktifCount',
            'riwayatCount',
            'semuaCount'
        ));
    }

        public function storeOrder(Request $request): RedirectResponse
    {
        if (! Auth::check()) {
            return redirect()->route('web.login')->with('error', 'Silakan login terlebih dahulu untuk membuat pesanan.');
        }

        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'product_variant_id' => ['nullable', 'exists:product_variants,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'delivery_method' => ['required', 'in:pickup,delivery'],
            'payment_method' => ['required', 'in:qris,transfer,cash'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $quantity = (int) $validated['quantity'];

        $result = DB::transaction(function () use ($validated, $quantity) {
            $product = Product::with('variants')->lockForUpdate()->findOrFail($validated['product_id']);

            if (! $product->is_active) {
                return back()->with('error', "Menu {$product->name} sedang nonaktif dan tidak dapat dipesan.");
            }

            if ($product->stock <= 0) {
                return back()->with('error', "Maaf, stok menu {$product->name} sedang habis.");
            }

            if ($product->stock < $quantity) {
                return back()->with('error', "Stok {$product->name} tidak mencukupi (tersisa {$product->stock}).");
            }

            $variant = null;
            if ($product->variants->count() > 0) {
                if (empty($validated['product_variant_id'])) {
                    return back()->with('error', "Silakan pilih varian yang tersedia untuk menu {$product->name}.");
                }

                $variant = ProductVariant::lockForUpdate()->find($validated['product_variant_id']);

                if (! $variant || (int) $variant->product_id !== (int) $product->id) {
                    return back()->with('error', 'Varian yang dipilih tidak sesuai dengan menu.');
                }

                if ($variant->stock <= 0) {
                    return back()->with('error', "Maaf, varian {$variant->name} pada {$product->name} sedang habis.");
                }

                if ($variant->stock < $quantity) {
                    return back()->with('error', "Stok varian {$variant->name} tidak mencukupi (tersisa {$variant->stock}).");
                }
            }

            $unitPrice = (int) $product->price + ($variant ? (int) $variant->additional_price : 0);
            $totalAmount = $unitPrice * $quantity;
            $orderNumber = 'ORD-' . now()->format('YmdHis') . '-' . random_int(100, 999);

            $order = Order::create([
                'order_number' => $orderNumber,
                'user_id' => Auth::id(),
                'total_amount' => $totalAmount,
                'delivery_method' => $validated['delivery_method'],
                'payment_method' => $validated['payment_method'],
                'payment_status' => 'pending',
                'status' => 'menunggu',
                'notes' => $validated['notes'] ?? null,
            ]);

            $order->items()->create([
                'product_id' => $product->id,
                'product_variant_id' => $variant?->id,
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'subtotal' => $totalAmount,
            ]);

            $product->decrement('stock', $quantity);
            if ($variant) {
                $variant->decrement('stock', $quantity);
            }

            StockLog::create([
                'product_id' => $product->id,
                'product_variant_id' => $variant?->id,
                'user_id' => Auth::id(),
                'quantity_change' => -$quantity,
                'reason' => "Pesanan {$order->order_number}",
            ]);

            return $order;
        });

        if ($result instanceof RedirectResponse) {
            return $result;
        }

        return redirect()
            ->route('web.orders', ['tab' => 'aktif'])
            ->with('success', "Pesanan {$result->order_number} berhasil dibuat! Menunggu verifikasi admin.");
    }


    public function verifyOrder(Order $order): RedirectResponse
    {
        if (! Auth::check()) {
            return redirect()->route('web.login')->with('error', 'Silakan login sebagai admin terlebih dahulu.');
        }

        if (Auth::user()->role !== 'admin') {
            abort(403, 'Akses ditolak. Fitur ini khusus Admin.');
        }

        if ($order->status !== 'menunggu' || $order->payment_status !== 'pending') {
            return back()->with('error', "Pesanan {$order->order_number} sudah tidak dalam status menunggu verifikasi.");
        }

        $order->update([
            'payment_status' => 'verified',
            'status' => 'diproses',
            'verified_by' => Auth::id(),
            'verified_at' => now(),
        ]);

        return back()->with('success', "Pesanan {$order->order_number} berhasil diverifikasi dan sedang diproses.");
    }

    public function completeOrder(Order $order): RedirectResponse
    {
        if (! Auth::check()) {
            return redirect()->route('web.login')->with('error', 'Silakan login sebagai admin terlebih dahulu.');
        }

        if (Auth::user()->role !== 'admin') {
            abort(403, 'Akses ditolak. Fitur ini khusus Admin.');
        }

        if ($order->status !== 'diproses') {
            return back()->with('error', 'Hanya pesanan berstatus diproses yang bisa ditandai selesai.');
        }

        $order->update([
            'status' => 'selesai',
        ]);

        return back()->with('success', "Pesanan {$order->order_number} telah selesai.");
    }

    public function cancelOrder(Order $order): RedirectResponse
    {
        if (! Auth::check()) {
            return redirect()->route('web.login')->with('error', 'Silakan login sebagai admin terlebih dahulu.');
        }

        if (Auth::user()->role !== 'admin') {
            abort(403, 'Akses ditolak. Fitur ini khusus Admin.');
        }

        if (! in_array($order->status, ['menunggu', 'diproses'], true)) {
            return back()->with('error', "Pesanan {$order->order_number} tidak bisa dibatalkan karena sudah {$order->status}.");
        }

        DB::transaction(function () use ($order) {
            $order->loadMissing(['items.product', 'items.variant']);

            foreach ($order->items as $item) {
                if ($item->product) {
                    $item->product->increment('stock', (int) $item->quantity);

                    if ($item->variant) {
                        $item->variant->increment('stock', (int) $item->quantity);
                    }

                    StockLog::create([
                        'product_id' => $item->product_id,
                        'product_variant_id' => $item->product_variant_id,
                        'user_id' => Auth::id(),
                        'quantity_change' => (int) $item->quantity,
                        'reason' => "Pesanan {$order->order_number} dibatalkan (stok kembali)",
                    ]);
                }
            }

            $order->update([
                'status' => 'dibatalkan',
                'payment_status' => $order->payment_status === 'pending' ? 'rejected' : $order->payment_status,
                'verified_by' => $order->verified_by ?? Auth::id(),
                'verified_at' => $order->verified_at ?? now(),
            ]);
        });

        return back()->with('success', "Pesanan {$order->order_number} dibatalkan dan stok menu telah dikembalikan.");
    }

    public function destroyOrder(Order $order): RedirectResponse
    {
        if (! Auth::check()) {
            return redirect()->route('web.login')->with('error', 'Silakan login sebagai admin terlebih dahulu.');
        }

        if (Auth::user()->role !== 'admin') {
            abort(403, 'Akses ditolak. Fitur ini khusus Admin.');
        }

        if (! in_array($order->status, ['selesai', 'dibatalkan'], true)) {
            return back()->with('error', "Pesanan {$order->order_number} masih aktif ({$order->status}). Selesaikan atau batalkan terlebih dahulu sebelum menghapus riwayat.");
        }

        try {
            $orderNumber = $order->order_number;

            DB::transaction(function () use ($order) {
                $order->items()->delete();
                $order->delete();
            });

            return back()->with('success', "Riwayat pesanan {$orderNumber} berhasil dihapus permanen.");
        } catch (\Throwable $e) {
            return back()->with('error', "Gagal menghapus riwayat pesanan {$order->order_number}.");
        }
    }



    // ==================== KELOLA PRODUK (TAMPIL, TAMBAH, UPDATE, HAPUS) ====================

       public function adminProducts(Request $request): View
    {
        $categories = Category::orderBy('name')->get();
        $products = Product::with(['category', 'variants'])->latest()->get();

        $logFilter = $request->query('log', 'semua');
        if (! in_array($logFilter, ['semua', 'pesanan', 'riwayat'], true)) {
            $logFilter = 'semua';
        }

        $stockLogsQuery = StockLog::with(['product', 'variant', 'user'])->latest();

        if ($logFilter === 'pesanan') {
            $stockLogsQuery->where('reason', 'like', 'Pesanan %');
        } elseif ($logFilter === 'riwayat') {
            $stockLogsQuery->where(function ($q) {
                $q->where('reason', 'not like', 'Pesanan %')
                    ->orWhereNull('reason');
            });
        }

        $stockLogs = $stockLogsQuery->take(15)->get();

        $pesananLogCount = StockLog::where('reason', 'like', 'Pesanan %')->count();
        $riwayatLogCount = StockLog::where(function ($q) {
            $q->where('reason', 'not like', 'Pesanan %')
                ->orWhereNull('reason');
        })->count();
        $totalLogCount = $pesananLogCount + $riwayatLogCount;

        return view('admin.products', compact(
            'categories',
            'products',
            'stockLogs',
            'logFilter',
            'pesananLogCount',
            'riwayatLogCount',
            'totalLogCount'
        ));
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

    public function destroyStockLog(StockLog $stockLog): RedirectResponse
    {
        if (! Auth::check()) {
            return redirect()->route('web.login')->with('error', 'Silakan login sebagai admin terlebih dahulu.');
        }

        if (Auth::user()->role !== 'admin') {
            abort(403, 'Akses ditolak. Fitur ini khusus Admin.');
        }

        $productName = $stockLog->product?->name ?? 'produk';
        $stockLog->delete();

        return back()->with('success', "Log mutasi stok ({$productName}) berhasil dihapus permanen.");
    }


    public function editProduct(Product $product): View
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.edit-product', compact('product', 'categories'));
    }

    public function updateProduct(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'integer', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'is_active' => ['required', 'boolean'],
        ]);

        DB::transaction(function () use ($validated, $product) {
            $oldStock = (int) $product->stock;
            $newStock = (int) $validated['stock'];

            $slug = $product->slug;
            if ($product->name !== $validated['name']) {
                $baseSlug = Str::slug($validated['name']);
                $slug = $baseSlug;
                $counter = 1;
                while (Product::where('slug', $slug)->where('id', '!=', $product->id)->exists()) {
                    $slug = $baseSlug . '-' . $counter++;
                }
            }

            $product->update([
                'category_id' => $validated['category_id'],
                'name' => $validated['name'],
                'slug' => $slug,
                'description' => $validated['description'] ?? null,
                'price' => $validated['price'],
                'stock' => $newStock,
                'is_active' => (bool) $validated['is_active'],
            ]);

            if ($newStock !== $oldStock) {
                $admin = Auth::user() ?? User::where('role', 'admin')->first();
                StockLog::create([
                    'product_id' => $product->id,
                    'product_variant_id' => null,
                    'user_id' => $admin?->id,
                    'quantity_change' => $newStock - $oldStock,
                    'reason' => 'Penyesuaian stok via Edit Menu',
                ]);
            }
        });

        return redirect()->route('web.admin.products')->with('success', "Menu {$product->name} berhasil diperbarui!");
    }

    public function destroyProduct(Product $product): RedirectResponse
    {
        try {
            $name = $product->name;
            $product->delete();

            return back()->with('success', "Menu {$name} berhasil dihapus.");
        } catch (\Throwable $e) {
            return back()->with('error', 'Menu tidak bisa dihapus karena sudah tercatat pada riwayat pesanan. Ubah status menjadi Nonaktif lewat tombol Edit.');
        }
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

    // ==================== PENGOLAHAN DATA USER (TAMPIL, TAMBAH, UPDATE, HAPUS) ====================

    public function adminUsers(): View
    {
        $users = User::orderBy('id')->get();

        return view('admin.users', compact('users'));
    }

    public function storeUser(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string'],
            'role' => ['required', 'in:admin,pelanggan'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
            'role' => $validated['role'],
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('success', 'Pengguna baru berhasil ditambahkan!');
    }

    public function editUser(User $user): View
    {
        return view('admin.edit-user', compact('user'));
    }

    public function updateUser(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email,' . $user->id],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string'],
            'role' => ['required', 'in:admin,pelanggan'],
            'password' => ['nullable', 'string', 'min:6'],
        ]);

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
            'role' => $validated['role'],
        ];

        if (! empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        return redirect()->route('web.admin.users')->with('success', "Data pengguna {$user->name} berhasil diperbarui!");
    }

    public function destroyUser(User $user): RedirectResponse
    {
        if (Auth::id() === $user->id) {
            return back()->with('error', 'Tidak dapat menghapus akun yang sedang aktif login.');
        }

        try {
            $name = $user->name;
            $user->delete();

            return back()->with('success', "Pengguna {$name} berhasil dihapus.");
        } catch (\Throwable $e) {
            return back()->with('error', 'Pengguna tidak dapat dihapus karena memiliki riwayat pesanan.');
        }
    }

    // ==================== AUTENTIKASI (REGISTER, LOGIN, LOGOUT) ====================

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
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
            'password' => Hash::make($validated['password']),
            'role' => 'pelanggan',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('web.home')->with('success', "Akun berhasil dibuat! Selamat datang, {$user->name}.");
    }


        public function loginForm(): View
    {
        return view('login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $targetRoute = Auth::user()->role === 'admin' ? 'web.dashboard' : 'web.home';

            return redirect()
                ->route($targetRoute)
                ->with('success', 'Selamat datang, ' . Auth::user()->name . '.');
        }

        return back()
            ->with('error', 'Email atau password tidak sesuai.')
            ->withInput($request->only('email'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('web.home')->with('success', 'Anda telah keluar.');
    }
}
