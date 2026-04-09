<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Book;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    /**
     * Tampilkan halaman keranjang
     */
    public function index()
    {
        /** @var User|null */
        $user = Auth::user();
        $cartItems = $user->cartItems()->with('book')->get();

        // Hitung total
        $total = $cartItems->sum(function ($item) {
            return $item->quantity * $item->book->price;
        });

        return view('user.cart.index', compact('cartItems', 'total'));
    }

    /**
     * Tambah item ke keranjang
     * Menggunakan database + backup session
     */
    public function add(Request $request, $bookId)
    {
        // Cek apakah user sudah login
        if (!Auth::check()) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu');
        }

        // Ambil buku
        $book = Book::findOrFail($bookId);

        // Cek stok
        if ($book->stock < 1) {
            return back()->with('error', 'Stok buku "' . $book->title . '" tidak tersedia');
        }

        // Cek apakah buku sudah ada di keranjang
        $cartItem = CartItem::where('user_id', Auth::id())
            ->where('book_id', $bookId)
            ->first();

        if ($cartItem) {
            // Tambah quantity
            $newQuantity = $cartItem->quantity + 1;

            // Validasi quantity tidak boleh melebihi stok
            if ($newQuantity > $book->stock) {
                return back()->with('error', 'Stok "' . $book->title . '" tidak cukup. Tersedia: ' . $book->stock . ', Diminta: ' . $newQuantity);
            }

            $cartItem->update(['quantity' => $newQuantity]);
            $message = 'Quantity "' . $book->title . '" diperbarui di keranjang';
        } else {
            // Buat cart item baru
            CartItem::create([
                'user_id' => Auth::id(),
                'book_id' => $bookId,
                'quantity' => 1,
            ]);
            $message = 'Buku "' . $book->title . '" ditambahkan ke keranjang';
        }

        // Backup ke session untuk redundansi
        $this->syncCartToSession();

        return redirect()->route('cart.index')->with('success', $message);
    }

    /**
     * Update quantity item di keranjang
     */
    public function update(Request $request, $cartItemId)
    {
        $cartItem = CartItem::findOrFail($cartItemId);

        // Pastikan item ini milik user yang login
        if ($cartItem->user_id != Auth::id()) {
            return back()->with('error', 'Unauthorized');
        }

        // Validasi quantity
        $quantity = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ])['quantity'];

        // Cek stok
        if ($quantity > $cartItem->book->stock) {
            return back()->with('error', 'Stok tidak cukup');
        }

        $cartItem->update(['quantity' => $quantity]);

        return back()->with('success', 'Quantity diperbarui');
    }

    /**
     * Hapus item dari keranjang
     */
    public function remove($cartItemId)
    {
        $cartItem = CartItem::findOrFail($cartItemId);

        // Pastikan item ini milik user yang login
        if ($cartItem->user_id != Auth::id()) {
            return back()->with('error', 'Unauthorized');
        }

        $cartItem->delete();

        return back()->with('success', 'Buku dihapus dari keranjang');
    }

    /**
     * Dapatkan jumlah item di keranjang (untuk AJAX/API)
     */
    public function count()
    {
        if (!Auth::check()) {
            return response()->json(['count' => 0]);
        }

        /** @var User|null */
        $user = Auth::user();
        $count = $user->cartItems()->count();

        return response()->json(['count' => $count]);
    }

    /**
     * Helper: Sync cart dari database ke session
     * Digunakan sebagai backup jika database bermasalah
     */
    private function syncCartToSession()
    {
        if (!Auth::check()) {
            return;
        }

        $cartItems = Auth::user()->cartItems()->with('book')->get();
        $sessionCart = [];

        foreach ($cartItems as $item) {
            $sessionCart[$item->book_id] = [
                'id' => $item->id,
                'book_id' => $item->book_id,
                'title' => $item->book->title,
                'price' => $item->book->price,
                'image' => $item->book->image ?? 'default.jpg',
                'quantity' => $item->quantity,
                'author' => $item->book->author,
            ];
        }

        session()->put('cart', $sessionCart);
    }
}
