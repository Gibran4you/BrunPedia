<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\Order;
use App\Models\User;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    /**
     * Middleware check: user harus admin
     * Auto-applied via route, atau gunakan middleware('role:admin')
     */

    /**
     * Tampilkan dashboard admin
     * Route: /admin/dashboard
     */
    public function index()
    {
        // Cek apakah user adalah admin
        /** @var User|null */
        $user = Auth::user();
        if (!$user->isAdmin()) {
            abort(403, 'Unauthorized - Admin only');
        }

        // Hitung statistik
        $totalBooks = Book::count();
        $totalCategories = Category::count();
        $totalOrders = Order::count();
        $totalUsers = User::count();
        $totalRevenue = Order::sum('total_price');

        // Ambil order terbaru (untuk dashboard info)
        $recentOrders = Order::with('user')->latest()->take(10)->get();

        // Ambil buku dengan stok rendah
        $lowStockBooks = Book::where('stock', '<', 5)->get();

        // Ambil pengguna terbaru dan kategori paling banyak buku
        $latestUsers = User::latest()->take(5)->get();
        $topCategories = Category::withCount('books')->orderByDesc('books_count')->take(4)->get();

        // Data grafik penjualan bulanan (12 bulan terakhir)
        $monthlySalesData = [];
        $monthLabels = [];
        for ($i = 11; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $month = $date->format('M Y');
            $revenue = Order::whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->sum('total_price');
            $monthLabels[] = $date->format('M');
            $monthlySalesData[] = $revenue;
        }

        // Ambil order yang belum dibayar (pending)
        $pendingOrders = Order::where('payment_status', '!=', 'completed')
            ->orWhere('payment_status', null)
            ->with('user')
            ->latest()
            ->take(8)
            ->get();

        // Count pending orders untuk notifikasi
        $pendingOrdersCount = Order::where('payment_status', '!=', 'completed')
            ->orWhere('payment_status', null)
            ->count();

        // Buat notifications array
        $notifications = [];
        if ($lowStockBooks->count() > 0) {
            $notifications[] = [
                'type' => 'warning',
                'message' => $lowStockBooks->count() . ' buku dengan stok rendah (<5)',
                'icon' => '⚠️',
                'link' => route('admin.books.index')
            ];
        }
        if ($pendingOrdersCount > 0) {
            $notifications[] = [
                'type' => 'info',
                'message' => $pendingOrdersCount . ' pesanan belum dibayar',
                'icon' => '💳',
                'link' => route('admin.orders.index')
            ];
        }
        $notifications[] = [
            'type' => 'success',
            'message' => 'Total revenue bulan ini: Rp ' . number_format(Order::whereMonth('created_at', now()->month)->sum('total_price'), 0, ',', '.'),
            'icon' => '💰',
            'link' => route('admin.reports.index')
        ];

        return view('pages.admin.index', compact(
            'totalBooks',
            'totalCategories',
            'totalOrders',
            'totalUsers',
            'totalRevenue',
            'recentOrders',
            'lowStockBooks',
            'latestUsers',
            'topCategories',
            'monthlySalesData',
            'monthLabels',
            'pendingOrders',
            'pendingOrdersCount',
            'notifications'
        ));
    }

    /**
     * Tampilkan halaman manajemen buku
     * Route: /admin/books
     */
    public function booksIndex()
    {
        /** @var User|null */
        $user = Auth::user();
        if (!$user->isAdmin()) {
            abort(403, 'Unauthorized - Admin only');
        }

        $books = Book::with('category')->paginate(20);
        $categories = Category::all();

        return view('pages.admin.books.index', compact('books', 'categories'));
    }

    /**
     * Tampilkan halaman manajemen order
     * Route: /admin/orders
     */
    public function ordersIndex()
    {
        /** @var User|null */
        $user = Auth::user();
        if (!$user->isAdmin()) {
            abort(403, 'Unauthorized - Admin only');
        }

        $orders = Order::with('user', 'items')->latest()->paginate(20);

        return view('pages.admin.orders.index', compact('orders'));
    }

    /**
     * Tampilkan halaman manajemen pesan dari contact form
     * Route: /admin/messages
     */
    public function messagesIndex()
    {
        /** @var User|null */
        $user = Auth::user();
        if (!$user->isAdmin()) {
            abort(403, 'Unauthorized - Admin only');
        }

        $messages = \App\Models\ContactMessage::latest()->paginate(20);

        return view('pages.admin.messages.index', compact('messages'));
    }

    /**
     * Tampilkan halaman manajemen user
     * Route: /admin/users
     */
    public function usersIndex()
    {
        /** @var User|null */
        $user = Auth::user();
        if (!$user->isAdmin()) {
            abort(403, 'Unauthorized - Admin only');
        }

        $users = User::paginate(20);

        return view('pages.admin.users.index', compact('users'));
    }

    /**
     * Tampilkan halaman manajemen penjual (seller)
     * Route: /admin/sellers
     */
    public function sellersIndex()
    {
        /** @var User|null */
        $user = Auth::user();
        if (!$user->isAdmin()) {
            abort(403, 'Unauthorized - Admin only');
        }

        $sellers = User::where('role', 'seller')->paginate(20);

        return view('pages.admin.sellers.index', compact('sellers'));
    }

    /**
     * Tampilkan halaman laporan
     * Route: /admin/reports
     */
    public function reportsIndex()
    {
        /** @var User|null */
        $user = Auth::user();
        if (!$user->isAdmin()) {
            abort(403, 'Unauthorized - Admin only');
        }

        return view('pages.admin.reports.index');
    }

    /**
     * AJAX: Return aggregated report data for dashboard widgets
     * Route: GET /admin/api/reports
     */
    public function apiReports(Request $request)
    {
        // Basic aggregates
        $totalRevenue = (float) Order::sum('total_price');

        $currentMonthRevenue = (float) Order::whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->sum('total_price');

        $prevMonth = now()->subMonth();
        $prevMonthRevenue = (float) Order::whereYear('created_at', $prevMonth->year)
            ->whereMonth('created_at', $prevMonth->month)
            ->sum('total_price');

        $growth = $prevMonthRevenue > 0 ? round((($currentMonthRevenue - $prevMonthRevenue) / $prevMonthRevenue) * 100, 2) : ($currentMonthRevenue > 0 ? 100.0 : 0.0);

        $averageOrder = (float) Order::avg('total_price') ?: 0.0;

        // Customer satisfaction (if reviews available)
        $customerSatisfaction = null;
        if (class_exists(Review::class)) {
            $customerSatisfaction = (float) Review::avg('rating') ?: null;
        }

        // Top products by sold quantity
        $topProductRows = DB::table('order_items')
            ->select('book_id', DB::raw('SUM(quantity) as sold'))
            ->groupBy('book_id')
            ->orderByDesc('sold')
            ->limit(6)
            ->get();

        $topProducts = [];
        foreach ($topProductRows as $r) {
            $book = Book::find($r->book_id);
            if (!$book) continue;
            $topProducts[] = [
                'id' => $book->id,
                'title' => $book->title,
                'sold' => (int) $r->sold,
                'cover_image' => $book->cover_image ? Storage::url($book->cover_image) : null,
            ];
        }

        // Top categories by book count
        $topCategories = Category::withCount('books')->orderByDesc('books_count')->limit(6)->get()->map(function ($c) {
            return ['id' => $c->id, 'name' => $c->name, 'count' => $c->books_count];
        });

        // Recent orders
        $recentOrders = Order::with('user')->latest()->limit(6)->get()->map(function ($o) {
            return [
                'id' => $o->id,
                'order_number' => $o->order_number,
                'total' => (float) $o->total_price,
                'status' => $o->status,
                'user' => $o->user ? $o->user->name : null,
                'created_at' => $o->created_at->toDateTimeString(),
            ];
        });

        return response()->json([
            'stats' => [
                'totalRevenue' => $totalRevenue,
                'currentMonthRevenue' => $currentMonthRevenue,
                'prevMonthRevenue' => $prevMonthRevenue,
                'growth' => $growth,
                'averageOrder' => $averageOrder,
                'customerSatisfaction' => $customerSatisfaction,
            ],
            'topProducts' => $topProducts,
            'topCategories' => $topCategories,
            'recentOrders' => $recentOrders,
        ]);
    }

    /**
     * Tampilkan halaman pengaturan
     * Route: /admin/settings
     */
    public function settingsIndex()
    {
        /** @var User|null */
        $user = Auth::user();
        if (!$user->isAdmin()) {
            abort(403, 'Unauthorized - Admin only');
        }

        return view('pages.admin.settings.index');
    }

    // ====== API ENDPOINTS FOR INTERACTIVE FEATURES ======

    /**
     * AJAX: Search books
     * Route: POST /admin/api/books/search
     */
    public function searchBooks()
    {
        $query = request('q', '');
        $category = request('category', '');

        $books = Book::with('category')
            ->when($query, function ($q) use ($query) {
                $q->where('title', 'like', "%{$query}%")
                    ->orWhere('author', 'like', "%{$query}%");
            })
            ->when($category, function ($q) use ($category) {
                $q->where('category_id', $category);
            })
            ->paginate(20);

        return response()->json($books);
    }

    /**
     * AJAX: Get single book for editing
     * Route: GET /admin/api/books/{id}
     */
    public function getBook($id)
    {
        try {
            $book = Book::find($id);

            if (!$book) {
                return response()->json(['error' => 'Buku tidak ditemukan'], 404);
            }

            return response()->json($book);
        } catch (\Exception $e) {
            \Log::error('Error getting book: ' . $e->getMessage());
            return response()->json(['error' => 'Gagal memuat data buku'], 500);
        }
    }

    /**
     * AJAX: Store new book
     * Route: POST /admin/api/books
     */
    public function storeBook()
    {
        try {
            $validated = request()->validate([
                'title' => 'required|string|max:255',
                'author' => 'required|string|max:255',
                'category_id' => 'required|exists:categories,id',
                'price' => 'required|numeric|min:0',
                'stock' => 'required|integer|min:0',
                'description' => 'nullable|string',
                'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            ]);

            // Handle file upload
            if (request()->hasFile('cover_image')) {
                try {
                    $file = request()->file('cover_image');
                    $path = $file->store('books', 'public');
                    $validated['cover_image'] = $path;
                } catch (\Exception $e) {
                    \Log::error('Error uploading book cover: ' . $e->getMessage());
                    return response()->json(['error' => 'Gagal upload gambar: ' . $e->getMessage()], 500);
                }
            }

            $book = Book::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Buku berhasil ditambahkan',
                'book' => $book
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Validation error creating book: ' . json_encode($e->errors()));
            return response()->json([
                'error' => 'Validasi gagal',
                'details' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            \Log::error('Error creating book: ' . $e->getMessage());
            return response()->json(['error' => 'Gagal menambahkan buku: ' . $e->getMessage()], 500);
        }
    }

    /**
     * AJAX: Update book
     * Route: PUT /admin/api/books/{id}
     */
    public function updateBook($id)
    {
        try {
            $book = Book::find($id);

            if (!$book) {
                return response()->json(['error' => 'Buku tidak ditemukan'], 404);
            }

            $validated = request()->validate([
                'title' => 'required|string|max:255',
                'author' => 'required|string|max:255',
                'category_id' => 'required|exists:categories,id',
                'price' => 'required|numeric|min:0',
                'stock' => 'required|integer|min:0',
                'description' => 'nullable|string',
                'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            ]);

            // Handle file upload
            if (request()->hasFile('cover_image')) {
                try {
                    // Delete old image if exists
                    if ($book->cover_image && \Storage::disk('public')->exists($book->cover_image)) {
                        \Storage::disk('public')->delete($book->cover_image);
                    }

                    $file = request()->file('cover_image');
                    $path = $file->store('books', 'public');
                    $validated['cover_image'] = $path;
                } catch (\Exception $e) {
                    \Log::error('Error uploading book cover: ' . $e->getMessage());
                    return response()->json(['error' => 'Gagal upload gambar: ' . $e->getMessage()], 500);
                }
            }

            $book->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Buku berhasil diperbarui',
                'book' => $book->fresh()
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Validation error updating book: ' . json_encode($e->errors()));
            return response()->json([
                'error' => 'Validasi gagal',
                'details' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            \Log::error('Error updating book: ' . $e->getMessage());
            return response()->json(['error' => 'Gagal memperbarui buku: ' . $e->getMessage()], 500);
        }
    }

    /**
     * AJAX: Delete book
     * Route: DELETE /admin/api/books/{id}
     */
    public function deleteBook($id)
    {
        $book = Book::find($id);

        if (!$book) {
            return response()->json(['error' => 'Buku tidak ditemukan'], 404);
        }

        $book->delete();

        return response()->json([
            'success' => true,
            'message' => 'Buku berhasil dihapus'
        ]);
    }

    // ====== USER API ENDPOINTS ======

    /**
     * AJAX: Search users
     * Route: POST /admin/api/users/search
     */
    public function searchUsers()
    {
        $query = request('q', '');
        $role = request('role', '');

        $users = User::when($query, function ($q) use ($query) {
            $q->where('name', 'like', "%{$query}%")
                ->orWhere('email', 'like', "%{$query}%");
        })
            ->when($role, function ($q) use ($role) {
                $q->where('role', $role);
            })
            ->paginate(20);

        return response()->json($users);
    }

    /**
     * AJAX: Get single user
     * Route: GET /admin/api/users/{id}
     */
    public function getUser($id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json(['error' => 'User tidak ditemukan'], 404);
        }

        return response()->json($user);
    }

    /**
     * AJAX: Update user
     * Route: PUT /admin/api/users/{id}
     */
    public function updateUser($id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json(['error' => 'User tidak ditemukan'], 404);
        }

        $validated = request()->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'role' => 'required|in:user,seller,admin',
        ]);

        $user->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'User berhasil diperbarui',
            'user' => $user
        ]);
    }

    /**
     * AJAX: Delete user
     * Route: DELETE /admin/api/users/{id}
     */
    public function deleteUser($id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json(['error' => 'User tidak ditemukan'], 404);
        }

        // Jangan hapus diri sendiri
        if ($user->id === Auth::id()) {
            return response()->json(['error' => 'Tidak dapat menghapus akun Anda sendiri'], 403);
        }

        $user->delete();

        return response()->json([
            'success' => true,
            'message' => 'User berhasil dihapus'
        ]);
    }

    /**
     * AJAX: Make user admin
     * Route: POST /admin/api/users/{id}/promote
     */
    public function promoteUser($id)
    {
        try {
            $user = User::find($id);

            if (!$user) {
                return response()->json(['error' => 'User tidak ditemukan'], 404);
            }

            if ($user->id === Auth::id()) {
                return response()->json(['error' => 'Tidak dapat mengubah role akun Anda sendiri'], 403);
            }

            $user->update(['role' => 'admin']);

            return response()->json([
                'success' => true,
                'message' => 'User dijadikan Admin',
                'user' => $user->fresh()
            ]);
        } catch (\Exception $e) {
            \Log::error('Error promoting user to admin: ' . $e->getMessage());
            return response()->json(['error' => 'Gagal mempromosikan user: ' . $e->getMessage()], 500);
        }
    }

    /**
     * AJAX: Make user seller
     * Route: POST /admin/api/users/{id}/promote-seller
     */
    public function promoteUserToSeller($id)
    {
        try {
            $user = User::find($id);

            if (!$user) {
                return response()->json(['error' => 'User tidak ditemukan'], 404);
            }

            if ($user->id === Auth::id()) {
                return response()->json(['error' => 'Tidak dapat mengubah role akun Anda sendiri'], 403);
            }

            if ($user->role === 'admin') {
                return response()->json(['error' => 'Tidak dapat mengubah role user yang sudah menjadi Admin'], 403);
            }

            $user->update(['role' => 'seller']);

            return response()->json([
                'success' => true,
                'message' => 'User dijadikan Seller',
                'user' => $user->fresh()
            ]);
        } catch (\Exception $e) {
            \Log::error('Error promoting user to seller: ' . $e->getMessage());
            return response()->json(['error' => 'Gagal mempromosikan user: ' . $e->getMessage()], 500);
        }
    }

    /**
     * AJAX: Demote user back to regular user
     * Route: POST /admin/api/users/{id}/demote
     */
    public function demoteUser($id)
    {
        try {
            $user = User::find($id);

            if (!$user) {
                return response()->json(['error' => 'User tidak ditemukan'], 404);
            }

            if ($user->id === Auth::id()) {
                return response()->json(['error' => 'Tidak dapat mengubah role akun Anda sendiri'], 403);
            }

            if ($user->role === 'user') {
                return response()->json(['error' => 'User sudah menjadi user biasa'], 400);
            }

            $user->update(['role' => 'user']);

            return response()->json([
                'success' => true,
                'message' => 'User dikembalikan ke status user biasa',
                'user' => $user->fresh()
            ]);
        } catch (\Exception $e) {
            \Log::error('Error demoting user: ' . $e->getMessage());
            return response()->json(['error' => 'Gagal menurunkan role user: ' . $e->getMessage()], 500);
        }
    }

    // ====== ORDER API ENDPOINTS ======

    /**
     * AJAX: Search orders
     * Route: POST /admin/api/orders/search
     */
    public function searchOrders()
    {
        $query = request('q', '');
        $status = request('status', '');

        $orders = Order::with('user', 'items')
            ->when($query, function ($q) use ($query) {
                $q->where('id', 'like', "%{$query}%")
                    ->orWhereHas('user', function ($q) use ($query) {
                        $q->where('name', 'like', "%{$query}%");
                    });
            })
            ->when($status, function ($q) use ($status) {
                $q->where('status', $status);
            })
            ->latest()
            ->paginate(20);

        return response()->json($orders);
    }

    /**
     * AJAX: Get single order
     * Route: GET /admin/api/orders/{id}
     */
    public function getOrder($id)
    {
        $order = Order::with('user', 'items')->find($id);

        if (!$order) {
            return response()->json(['error' => 'Order tidak ditemukan'], 404);
        }

        return response()->json($order);
    }

    /**
     * AJAX: Update order status
     * Route: PUT /admin/api/orders/{id}
     */
    public function updateOrder($id)
    {
        $order = Order::find($id);

        if (!$order) {
            return response()->json(['error' => 'Order tidak ditemukan'], 404);
        }

        $validated = request()->validate([
            'status' => 'required|in:pending,completed,cancelled',
        ]);

        $order->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Status order berhasil diperbarui',
            'order' => $order->load('user', 'items')
        ]);
    }
}
