<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Book;
use App\Models\CartItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    /**
     * Tampilkan halaman checkout dengan cart user
     */
    public function index()
    {
        // Pastikan user sudah login
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        /** @var \App\Models\User|null */
        $user = Auth::user();

        // Ambil cart items user
        $cartItems = $user->cartItems()->with('book')->get();

        // Jika cart kosong, redirect ke halaman cart
        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang Anda kosong. Tambahkan buku terlebih dahulu.');
        }

        // Hitung total harga
        $total = $cartItems->sum(function ($item) {
            return $item->quantity * $item->book->price;
        });

        // Payment methods dengan deskripsi lengkap
        $paymentMethods = [
            'bank_transfer' => [
                'label' => '💳 Transfer Bank',
                'description' => 'Terpercaya & Aman',
                'details' => 'Semua bank lokal dan internasional'
            ],
            'ewallet_dana' => [
                'label' => '📱 Dana',
                'description' => 'E-Wallet Indonesia',
                'details' => 'Cepat dan praktis'
            ],
            'ewallet_ovo' => [
                'label' => '📱 OVO',
                'description' => 'E-Wallet Terpercaya',
                'details' => 'Cashback tersedia'
            ],
            'ewallet_gopay' => [
                'label' => '📱 GoPay',
                'description' => 'E-Wallet dari Gojek',
                'details' => 'Integrasi dengan Go-jek'
            ],
            'qris' => [
                'label' => '📲 QRIS',
                'description' => 'Quick Response Code',
                'details' => 'Scan dan bayar instant'
            ],
            'cod' => [
                'label' => '🚚 COD (Bayar di Tempat)',
                'description' => 'Bayar saat barang tiba',
                'details' => 'Gratis biaya admin'
            ],
        ];

        return view('checkout.index', [
            'cartItems' => $cartItems,
            'total' => $total,
            'totalPrice' => $total,
            'user' => $user,
            'paymentMethods' => $paymentMethods,
        ]);
    }

    /**
     * Proses checkout dan buat order
     * Menggunakan database transaction untuk konsistensi data
     */
    public function processCheckout(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'recipient_name' => 'required|string|max:255',
            'phone' => [
                'required',
                'string',
                'max:20',
                function ($attribute, $value, $fail) {
                    if (!preg_match('/^(\\+62|62|0)[0-9]{9,12}$/', $value)) {
                        $fail('Format nomor telepon tidak valid. Gunakan format: +62, 62, atau 0');
                    }
                },
            ],
            'address' => 'required|string|max:500',
            'city' => 'required|string|max:100',
            'province' => 'required|string|max:100',
            'postal_code' => [
                'required',
                'string',
                'max:10',
                function ($attribute, $value, $fail) {
                    if (!preg_match('/^[0-9]{5}$/', $value)) {
                        $fail('Kode pos harus 5 digit angka.');
                    }
                },
            ],
            'payment_method' => 'required|in:bank_transfer,ewallet_dana,ewallet_ovo,ewallet_gopay,qris,cod',
            'notes' => 'nullable|string|max:500',
        ], [
            'recipient_name.required' => 'Nama penerima wajib diisi.',
            'recipient_name.string' => 'Nama penerima harus berupa teks.',
            'phone.required' => 'Nomor telepon wajib diisi.',
            'phone.regex' => 'Format nomor telepon tidak valid. Gunakan format: +62, 62, atau 0',
            'address.required' => 'Alamat pengiriman wajib diisi.',
            'address.string' => 'Alamat harus berupa teks.',
            'city.required' => 'Kota wajib diisi.',
            'province.required' => 'Provinsi wajib diisi.',
            'postal_code.required' => 'Kode pos wajib diisi.',
            'postal_code.regex' => 'Kode pos harus 5 digit angka.',
            'payment_method.required' => 'Metode pembayaran wajib dipilih.',
            'payment_method.in' => 'Metode pembayaran yang dipilih tidak valid.',
        ]);

        /** @var \App\Models\User|null */
        $user = Auth::user();

        // Gunakan Database Transaction untuk menjamin konsistensi data
        try {
            $order = DB::transaction(function () use ($user, $validated) {
                // 1. Ambil cart items user
                $cartItems = $user->cartItems()->with('book')->get();

                if ($cartItems->isEmpty()) {
                    throw new \Exception('Keranjang Anda kosong.');
                }

                // 2. Hitung total harga
                $total = $cartItems->sum(function ($item) {
                    return $item->quantity * $item->book->price;
                });

                // 3. Validasi stok sebelum membuat order
                foreach ($cartItems as $item) {
                    if ($item->book->stock < $item->quantity) {
                        throw new \Exception(
                            "Stok buku '{$item->book->title}' tidak cukup. "
                                . "Tersedia: {$item->book->stock}, Diminta: {$item->quantity}"
                        );
                    }
                }

                // 4. Buat order baru dengan order number yang unik
                $orderNumber = 'ORD-' . date('YmdHis') . '-' . rand(1000, 9999);

                // Normalisasi payment method untuk storage
                $paymentMethod = $validated['payment_method'];
                if (str_starts_with($paymentMethod, 'ewallet_')) {
                    $paymentMethod = 'ewallet';
                }

                $order = Order::create([
                    'user_id' => $user->id,
                    'order_number' => $orderNumber,
                    'total_amount' => $total,
                    'total_price' => $total,
                    'subtotal' => $total,
                    'status' => 'pending',
                    'payment_status' => 'unpaid',
                    'payment_method' => $paymentMethod,
                    'recipient_name' => $validated['recipient_name'],
                    'customer_name' => $validated['recipient_name'],
                    'phone' => $validated['phone'],
                    'customer_phone' => $validated['phone'],
                    'address' => $validated['address'],
                    'shipping_address' => $validated['address'],
                    'city' => $validated['city'],
                    'province' => $validated['province'],
                    'postal_code' => $validated['postal_code'],
                    'notes' => $validated['notes'] ?? '',
                ]);

                // 5. Pindahkan cart items ke order items dan kurangi stok
                foreach ($cartItems as $item) {
                    // Simpan ke order_items
                    OrderItem::create([
                        'order_id' => $order->id,
                        'book_id' => $item->book_id,
                        'quantity' => $item->quantity,
                        'price_per_item' => $item->book->price,
                    ]);

                    // Kurangi stok buku
                    $item->book->update([
                        'stock' => $item->book->stock - $item->quantity,
                    ]);
                }

                // 6. Buat payment record dengan detail metode
                \App\Models\Payment::create([
                    'order_id' => $order->id,
                    'method' => $validated['payment_method'],
                    'status' => 'pending',
                    'amount' => $total,
                    'transaction_id' => 'TRX-' . time() . '-' . $order->id,
                ]);

                // 7. Hapus cart items
                CartItem::where('user_id', $user->id)->delete();

                return $order;
            });

            // Success - redirect to payment page
            return redirect()
                ->route('payment.show', $order->id)
                ->with('success', 'Order berhasil dibuat! Order #' . $order->order_number . '. Lanjutkan dengan pembayaran.');
        } catch (\Exception $e) {
            // Error handling - transaction akan otomatis di-rollback oleh Laravel
            return back()
                ->withInput()
                ->with('error', 'Gagal memproses checkout: ' . $e->getMessage());
        }
    }

    /**
     * Tampilkan halaman konfirmasi order
     */
    public function confirmation($orderId)
    {
        /** @var \App\Models\User|null */
        $user = Auth::user();

        // Cari order berdasarkan ID dan user yang login
        $order = Order::where('id', $orderId)
            ->where('user_id', $user->id)
            ->with(['orderItems.book', 'payment', 'shipment'])
            ->firstOrFail();

        return view('user.checkout.confirmation', [
            'order' => $order,
        ]);
    }
}
