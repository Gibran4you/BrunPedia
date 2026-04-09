<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use App\Models\Wishlist;
use App\Models\Review;
use App\Models\Book;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class DashboardController extends Controller
{
    /**
     * Tampilkan dashboard user
     * Route: /dashboard (protected by auth middleware)
     */
    public function index()
    {
        /** @var User|null */
        $user = Auth::user();

        // Ambil order user saat ini
        $orders = $user->orders()->latest()->paginate(10);

        // Hitung statistik
        $totalOrders = $user->orders()->count();
        $totalSpent = $user->orders()->sum('total_price');
        $cartCount = $user->cartItems()->count();

        return view('pages.dashboard', compact('orders', 'totalOrders', 'totalSpent', 'cartCount'));
    }

    /**
     * Tampilkan daftar order user
     * Route: /orders
     */
    public function orders()
    {
        /** @var User|null */
        $user = Auth::user();
        $orders = $user->orders()->latest()->paginate(15);

        // Calculate statistics
        $totalOrders = $user->orders()->count();
        $totalSpent = $user->orders()->sum('total_amount') ?? $user->orders()->sum('total_price');
        $activeOrders = $user->orders()->whereIn('status', ['pending', 'processing', 'shipped', 'pending_verification', 'pending_delivery'])->count();
        $completedOrders = $user->orders()->where('status', 'delivered')->count();

        return view('pages.orders.index', compact('orders', 'totalOrders', 'totalSpent', 'activeOrders', 'completedOrders'));
    }

    /**
     * Tampilkan detail order user
     * Route: /orders/{orderId}
     */
    public function orderDetail($orderId)
    {
        /** @var User|null */
        $user = Auth::user();
        $order = Order::where('id', $orderId)->where('user_id', $user->id)->firstOrFail();

        return view('pages.orders.show', compact('order'));
    }

    /**
     * Tampilkan profil user
     * Route: /profile
     */
    public function profile()
    {
        /** @var User|null */
        $user = Auth::user();

        return view('pages.profile', compact('user'));
    }

    /**
     * Update profil user
     * Route: PUT /profile
     */
    public function updateProfile()
    {
        /** @var User|null */
        $user = Auth::user();

        $validated = request()->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
        ], [
            'name.required' => 'Nama tidak boleh kosong',
            'name.max' => 'Nama tidak boleh lebih dari 255 karakter',
            'email.required' => 'Email tidak boleh kosong',
            'email.email' => 'Format email tidak valid',
            'email.unique' => 'Email sudah terdaftar',
        ]);

        $user->update($validated);

        return redirect()->route('profile.index')->with('success', 'Profil berhasil diperbarui!');
    }

    /**
     * Ubah password user
     * Route: PUT /profile/change-password
     */
    public function changePassword()
    {
        /** @var User|null */
        $user = Auth::user();

        $validated = request()->validate([
            'current_password' => [
                'required',
                function ($attribute, $value, $fail) use ($user) {
                    if (!\Hash::check($value, $user->password)) {
                        $fail('Password saat ini salah');
                    }
                },
            ],
            'password' => 'required|string|min:8|confirmed',
        ], [
            'current_password.required' => 'Password saat ini harus diisi',
            'password.required' => 'Password baru harus diisi',
            'password.min' => 'Password baru minimal 8 karakter',
            'password.confirmed' => 'Konfirmasi password tidak cocok',
        ]);

        $user->update([
            'password' => \Hash::make($validated['password']),
        ]);

        return redirect()->route('profile.index')->with('success', 'Password berhasil diubah!');
    }

    /**
     * Tampilkan wishlist user
     * Route: /wishlist
     */
    public function wishlist()
    {
        /** @var User|null */
        $user = Auth::user();
        $wishlists = $user->wishlists()->with('book')->latest()->get();

        return view('user.wishlist.index', compact('wishlists'));
    }

    /**
     * Toggle wishlist untuk sebuah buku
     * Route: POST /wishlist/{bookId}
     */
    public function toggleWishlist($bookId)
    {
        /** @var User|null */
        $user = Auth::user();
        $book = Book::findOrFail($bookId);

        $wishlist = Wishlist::where('user_id', $user->id)
            ->where('book_id', $bookId)
            ->first();

        if ($wishlist) {
            $wishlist->delete();
            return redirect()->back()->with('success', 'Dihapus dari wishlist');
        } else {
            Wishlist::create([
                'user_id' => $user->id,
                'book_id' => $bookId,
            ]);
            return redirect()->back()->with('success', 'Ditambahkan ke wishlist');
        }
    }

    /**
     * Hapus item dari wishlist
     * Route: DELETE /wishlist/{wishlistId}
     */
    public function removeWishlist($wishlistId)
    {
        /** @var User|null */
        $user = Auth::user();
        $wishlist = Wishlist::where('user_id', $user->id)->findOrFail($wishlistId);

        $wishlist->delete();

        return redirect()->route('wishlist.index')->with('success', 'Item dihapus dari wishlist');
    }

    /**
     * Simpan review untuk sebuah buku
     * Route: POST /reviews/{bookId}
     */
    public function storeReview($bookId)
    {
        /** @var User|null */
        $user = Auth::user();
        $book = Book::findOrFail($bookId);

        $validated = request()->validate([
            'rating' => 'required|integer|min:1|max:5',
            'review_text' => 'required|string|min:10|max:1000',
        ], [
            'rating.required' => 'Rating harus dipilih',
            'rating.integer' => 'Rating harus berupa angka',
            'rating.min' => 'Rating minimal 1 bintang',
            'rating.max' => 'Rating maksimal 5 bintang',
            'review_text.required' => 'Ulasan tidak boleh kosong',
            'review_text.min' => 'Ulasan minimal 10 karakter',
            'review_text.max' => 'Ulasan maksimal 1000 karakter',
        ]);

        // Cek apakah user sudah pernah memberi review
        $existingReview = Review::where('user_id', $user->id)
            ->where('book_id', $bookId)
            ->first();

        if ($existingReview) {
            $existingReview->update($validated);
            return redirect()->back()->with('success', 'Review berhasil diperbarui!');
        }

        Review::create([
            'user_id' => $user->id,
            'book_id' => $bookId,
            'rating' => $validated['rating'],
            'review_text' => $validated['review_text'],
        ]);

        return redirect()->back()->with('success', 'Terima kasih untuk reviewnya!');
    }

    /**
     * Hapus review
     * Route: DELETE /reviews/{reviewId}
     */
    public function destroyReview($reviewId)
    {
        /** @var User|null */
        $user = Auth::user();
        $review = Review::where('user_id', $user->id)->findOrFail($reviewId);

        $review->delete();

        return redirect()->back()->with('success', 'Review dihapus');
    }
}
