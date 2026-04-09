<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class PaymentController extends Controller
{
    /**
     * Tampilkan halaman payment untuk order tertentu
     * Route: GET /orders/{orderId}/payment
     */
    public function showPayment($orderId)
    {
        /** @var \App\Models\User|null */
        $user = Auth::user();

        // Cari order berdasarkan ID dan user
        $order = Order::where('id', $orderId)
            ->where('user_id', $user->id)
            ->with('orderItems.book')
            ->firstOrFail();

        return view('user.payment.index', compact('order'));
    }

    /**
     * Proses pembayaran
     * Route: PUT /orders/{orderId}/payment
     */
    public function processPayment(Request $request, $orderId)
    {
        /** @var \App\Models\User|null */
        $user = Auth::user();

        // Cari order
        $order = Order::where('id', $orderId)
            ->where('user_id', $user->id)
            ->firstOrFail();

        // Cek apakah order sudah dibayar
        if ($order->payment_status === 'paid') {
            return redirect()->route('payment.show', $orderId)
                ->with('warning', 'Pesanan ini sudah dibayar sebelumnya.');
        }

        // Validasi input
        $rules = [
            'payment_method' => 'required|in:bank_transfer,cod',
        ];

        // Jika metode bank_transfer, wajib ada bukti pembayaran
        if ($request->payment_method === 'bank_transfer') {
            $rules['payment_proof'] = 'required|file|mimes:jpg,jpeg,png,pdf|max:5120'; // 5MB
        }

        $validated = $request->validate($rules, [
            'payment_method.required' => 'Pilih metode pembayaran',
            'payment_method.in' => 'Metode pembayaran tidak valid',
            'payment_proof.required' => 'Bukti pembayaran wajib diunggah untuk transfer bank',
            'payment_proof.file' => 'File harus berupa gambar atau PDF',
            'payment_proof.mimes' => 'Format file harus JPG, PNG, atau PDF',
            'payment_proof.max' => 'Ukuran file maksimal 5MB',
        ]);

        try {
            // Upload bukti pembayaran jika ada
            $proofPath = null;
            if ($request->hasFile('payment_proof')) {
                $file = $request->file('payment_proof');
                $filename = 'payment_' . $order->id . '_' . time() . '.' . $file->getClientOriginalExtension();
                $proofPath = $file->storeAs('payments', $filename, 'public');
            }

            // Update order payment_method
            $order->update([
                'payment_method' => $validated['payment_method'],
            ]);

            // Create atau update payment record
            $payment = Payment::updateOrCreate(
                ['order_id' => $order->id],
                [
                    'method' => $validated['payment_method'],
                    'amount' => $order->total_amount,
                    'status' => 'pending', // Akan menjadi 'completed' setelah verifikasi admin
                    'proof_path' => $proofPath,
                    'transaction_id' => 'TRX-' . time() . '-' . $order->id,
                    'verified_at' => null,
                    'verified_by' => null,
                ]
            );

            // Update order status
            if ($validated['payment_method'] === 'cod') {
                // COD langsung diubah jadi pending (menunggu pickup kurir)
                $order->update([
                    'payment_status' => 'pending_delivery',
                    'status' => 'processing',
                ]);
            } else {
                // Transfer bank menunggu verifikasi admin
                $order->update([
                    'payment_status' => 'pending_verification',
                    'status' => 'pending_verification',
                ]);
            }

            // Return response
            if ($validated['payment_method'] === 'cod') {
                return redirect()->route('orders.show', $order->id)
                    ->with('success', 'Pesanan berhasil dikonfirmasi! Pembayaran akan dilakukan saat pengiriman.')
                    ->with('redirect', route('orders.show', $order->id));
            } else {
                return redirect()->route('payment.confirmation', $order->id)
                    ->with('success', 'Bukti pembayaran berhasil diunggah! Menunggu verifikasi admin.')
                    ->with('redirect', route('orders.show', $order->id));
            }
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal memproses pembayaran: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Halaman konfirmasi pembayaran
     * Route: GET /orders/{orderId}/payment/confirmation
     */
    public function confirmation($orderId)
    {
        /** @var \App\Models\User|null */
        $user = Auth::user();

        $order = Order::where('id', $orderId)
            ->where('user_id', $user->id)
            ->with(['orderItems.book', 'payment'])
            ->firstOrFail();

        return view('user.payment.confirmation', compact('order'));
    }
}
