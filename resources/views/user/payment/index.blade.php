@extends('layouts.dashboard')

@section('title', 'Pembayaran - Brun Pedia')

@section('page-title', '💳 Konfirmasi Pembayaran')

@section('content')
<div class="space-y-6">
    <!-- Alert untuk order yang sudah dibayar -->
    @if($order && $order->payment_status === 'paid')
        <div class="bg-gradient-to-r from-emerald-50 to-green-50 border-2 border-emerald-300 rounded-xl p-6 flex items-center gap-4">
            <div class="text-5xl">✅</div>
            <div>
                <h3 class="text-2xl font-bold text-emerald-900">Pembayaran Sudah Dikonfirmasi!</h3>
                <p class="text-emerald-700 mt-1">Pesanan Anda telah kami terima dan sedang diproses.</p>
                <a href="{{ route('orders.show', $order->id) }}" class="inline-block mt-3 text-emerald-600 font-semibold hover:underline">
                    → Lihat Detail Pesanan
                </a>
            </div>
        </div>
    @endif

    <!-- Main Payment Container -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- LEFT: Order Summary -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Order Header Card -->
            <div class="bg-white rounded-2xl shadow-lg p-8 border-l-4 border-indigo-600">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <p class="text-sm text-gray-600 mb-1 uppercase font-semibold tracking-wide">Nomor Pesanan</p>
                        <h2 class="text-3xl font-bold text-indigo-600">{{ $order->order_number }}</h2>
                    </div>
                    <div class="text-5xl">📦</div>
                </div>
                <div class="flex items-center justify-between pt-4 border-t border-gray-200">
                    <span class="text-gray-700">Tanggal Pesanan:</span>
                    <span class="font-semibold text-gray-900">{{ $order->created_at->format('d M Y, H:i') }}</span>
                </div>
            </div>

            <!-- Order Items List -->
            <div class="bg-white rounded-2xl shadow-lg p-8 border-t-4 border-blue-500">
                <h3 class="text-2xl font-bold text-gray-900 mb-6 flex items-center gap-2">
                    📚 Rincian Pesanan
                </h3>

                <div class="space-y-4">
                    @foreach($order->orderItems as $item)
                        <div class="flex items-center gap-6 p-5 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl border border-blue-100 hover:shadow-md transition">
                            <!-- Book Cover -->
                            <div class="w-20 h-28 bg-gradient-to-br from-blue-400 to-blue-600 rounded-lg flex-shrink-0 flex items-center justify-center text-white overflow-hidden">
                                @if($item->book->cover_image && \Storage::disk('public')->exists($item->book->cover_image))
                                    <img src="{{ asset('storage/' . $item->book->cover_image) }}" alt="{{ $item->book->title }}" class="w-full h-full object-cover">
                                @else
                                    <span class="text-4xl">📖</span>
                                @endif
                            </div>

                            <!-- Item Details -->
                            <div class="flex-1">
                                <h4 class="font-bold text-gray-900 text-lg">{{ $item->book->title }}</h4>
                                <p class="text-sm text-gray-600 mt-1">Penulis: {{ $item->book->author }}</p>
                                <div class="flex items-center gap-4 mt-3">
                                    <span class="px-3 py-1 bg-white rounded-full text-sm font-semibold text-blue-600 border border-blue-200">Qty: {{ $item->quantity }}</span>
                                    <span class="text-gray-600">@</span>
                                    <span class="font-semibold text-gray-900">Rp {{ number_format($item->unit_price, 0, ',', '.') }}</span>
                                </div>
                            </div>

                            <!-- Item Total -->
                            <div class="text-right flex-shrink-0">
                                <p class="text-sm text-gray-600 mb-1">Subtotal</p>
                                <p class="text-2xl font-bold text-indigo-600">Rp {{ number_format($item->unit_price * $item->quantity, 0, ',', '.') }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Shipping Information -->
            <div class="bg-white rounded-2xl shadow-lg p-8 border-l-4 border-green-500">
                <h3 class="text-2xl font-bold text-gray-900 mb-6 flex items-center gap-2">
                    📍 Alamat Pengiriman
                </h3>

                <div class="space-y-4">
                    <div class="flex items-start gap-4 p-4 bg-green-50 rounded-lg border border-green-200">
                        <span class="text-2xl mt-1">👤</span>
                        <div class="flex-1">
                            <p class="text-sm text-gray-600 mb-1">Penerima</p>
                            <p class="font-semibold text-gray-900 text-lg">{{ $order->recipient_name }}</p>
                            <p class="text-sm text-gray-700 mt-2">Telepon: {{ $order->phone }}</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4 p-4 bg-green-50 rounded-lg border border-green-200">
                        <span class="text-2xl">📮</span>
                        <div class="flex-1">
                            <p class="text-sm text-gray-600 mb-1">Alamat Lengkap</p>
                            <p class="font-semibold text-gray-900 text-lg">{{ $order->address }}</p>
                            <p class="text-gray-700 mt-1">{{ $order->city }}, {{ $order->province }} {{ $order->postal_code }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- RIGHT: Payment Methods & Total -->
        <div class="lg:col-span-1">
            <div class="sticky top-32 space-y-6">
                <!-- Total Price Card -->
                <div class="bg-gradient-to-br from-emerald-500 via-green-500 to-emerald-600 text-white rounded-2xl shadow-2xl p-8 transform hover:scale-105 transition">
                    <p class="text-emerald-100 text-sm font-semibold uppercase tracking-wider mb-2">Total Pembayaran</p>
                    <div class="text-5xl font-bold mb-2">
                        Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                    </div>
                    <div class="pt-4 border-t border-emerald-300">
                        <dl class="space-y-2 text-sm">
                            <div class="flex justify-between">
                                <dt class="text-emerald-100">Subtotal:</dt>
                                <dd class="font-semibold">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="text-emerald-100">Ongkir:</dt>
                                <dd class="font-semibold text-emerald-200">Gratis</dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="text-emerald-100">Diskon:</dt>
                                <dd class="font-semibold">Rp 0</dd>
                            </div>
                        </dl>
                    </div>
                </div>

                <!-- Payment Methods -->
                <div class="bg-white rounded-2xl shadow-lg p-6 border-t-4 border-purple-500" @if($order->payment_status === 'paid') style="opacity: 0.7;" @endif>
                    <h3 class="text-xl font-bold text-gray-900 mb-6 flex items-center gap-2">
                        💳 Metode Pembayaran
                    </h3>

                    @if($order->payment_status !== 'paid')
                        <form action="{{ route('payment.process', $order->id) }}" method="POST" enctype="multipart/form-data" id="paymentForm">
                            @csrf
                            @method('PUT')

                            <!-- Bank Transfer Option -->
                            <div class="mb-4">
                                <label class="flex items-center p-4 border-2 border-gray-300 rounded-xl cursor-pointer hover:border-indigo-500 hover:bg-indigo-50 transition" id="bankTransferLabel">
                                    <input 
                                        type="radio" 
                                        name="payment_method" 
                                        value="bank_transfer" 
                                        class="w-5 h-5 text-indigo-600 cursor-pointer"
                                        {{ $order->payment_method === 'bank_transfer' ? 'checked' : '' }}
                                        onchange="toggleUploadForm()"
                                    >
                                    <span class="ml-4 flex-1">
                                        <span class="font-bold text-gray-900 text-lg">🏦 Transfer Bank</span>
                                        <p class="text-sm text-gray-600 mt-1">Transfer ke rekening BCA</p>
                                    </span>
                                    <span class="text-3xl">→</span>
                                </label>
                            </div>

                            <!-- COD Option -->
                            <div class="mb-6">
                                <label class="flex items-center p-4 border-2 border-gray-300 rounded-xl cursor-pointer hover:border-blue-500 hover:bg-blue-50 transition" id="codLabel">
                                    <input 
                                        type="radio" 
                                        name="payment_method" 
                                        value="cod" 
                                        class="w-5 h-5 text-blue-600 cursor-pointer"
                                        {{ $order->payment_method === 'cod' ? 'checked' : '' }}
                                        onchange="toggleUploadForm()"
                                    >
                                    <span class="ml-4 flex-1">
                                        <span class="font-bold text-gray-900 text-lg">🚚 Bayar Saat Tiba (COD)</span>
                                        <p class="text-sm text-gray-600 mt-1">Bayar langsung kepada kurir</p>
                                    </span>
                                    <span class="text-3xl">→</span>
                                </label>
                            </div>

                            <!-- Bank Info (Tampilkan jika Transfer) -->
                            <div id="bankInfo" class="mb-6 p-6 bg-gradient-to-br from-indigo-50 to-blue-50 rounded-xl border-2 border-indigo-200 hidden">
                                <h4 class="font-bold text-gray-900 mb-4 flex items-center gap-2">
                                    🏦 Data Rekening
                                </h4>
                                <div class="space-y-3">
                                    <div class="flex items-center justify-between p-3 bg-white rounded-lg border border-indigo-100">
                                        <span class="text-gray-700">Bank</span>
                                        <span class="font-bold text-gray-900">BCA</span>
                                    </div>
                                    <div class="flex items-center justify-between p-3 bg-white rounded-lg border border-indigo-100">
                                        <span class="text-gray-700">Nomor Rekening</span>
                                        <span class="font-mono font-bold text-gray-900 cursor-pointer hover:text-indigo-600 select-all" id="rekening">1234567890</span>
                                    </div>
                                    <div class="flex items-center justify-between p-3 bg-white rounded-lg border border-indigo-100">
                                        <span class="text-gray-700">Atas Nama</span>
                                        <span class="font-bold text-gray-900">PT. Buku Pedia</span>
                                    </div>
                                    <div class="p-3 bg-blue-100 rounded-lg border border-blue-300 mt-3">
                                        <p class="text-sm text-blue-800">
                                            <strong>💡 Tips:</strong> Salin nomor rekening dan transfer sesuai jumlah yang tertera.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Upload Bukti Pembayaran (Tampilkan jika Transfer) -->
                            <div id="uploadProof" class="mb-6 hidden">
                                <label class="block text-gray-900 font-bold mb-3 flex items-center gap-2">
                                    📸 Upload Bukti Pembayaran
                                    <span class="text-red-500">*</span>
                                </label>
                                <div class="border-2 border-dashed border-indigo-300 rounded-xl p-6 text-center bg-indigo-50 hover:bg-indigo-100 transition cursor-pointer" id="dropZone">
                                    <input 
                                        type="file" 
                                        name="payment_proof" 
                                        id="paymentProof" 
                                        class="hidden" 
                                        accept="image/*"
                                    >
                                    <span class="text-4xl block mb-2">📁</span>
                                    <p class="font-semibold text-gray-900">Klik atau drag file gambar di sini</p>
                                    <p class="text-sm text-gray-600 mt-1">JPG, PNG, atau PDF (Maks 5MB)</p>
                                    <p class="text-xs text-gray-500 mt-2 font-mono" id="fileName"></p>
                                </div>
                                @error('payment_proof')
                                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Submit Button -->
                            <button 
                                type="submit" 
                                class="w-full bg-gradient-to-r from-indigo-600 to-purple-600 text-white py-4 rounded-xl hover:shadow-lg transform hover:scale-105 transition font-bold text-lg flex items-center justify-center gap-2">
                                ✅ Konfirmasi Pembayaran
                            </button>

                            <p class="text-xs text-gray-600 text-center mt-4">
                                Dengan mengklik tombol di atas, Anda setuju dengan syarat dan ketentuan yang berlaku.
                            </p>
                        </form>
                    @else
                        <!-- Jika sudah dibayar -->
                        <div class="text-center py-6">
                            <div class="text-6xl mb-3">✅</div>
                            <p class="text-lg font-bold text-emerald-600">Pembayaran Sudah Dikonfirmasi</p>
                            <p class="text-sm text-gray-600 mt-2">Terima kasih telah melakukan pembayaran.</p>
                        </div>
                    @endif
                </div>

                <!-- Info Box -->
                <div class="bg-gradient-to-br from-amber-50 to-orange-50 rounded-xl p-6 border-l-4 border-amber-500">
                    <h4 class="font-bold text-amber-900 mb-3 flex items-center gap-2">
                        ⏱️ Waktu Konfirmasi
                    </h4>
                    <p class="text-sm text-amber-800 leading-relaxed">
                        Pembayaran akan dikonfirmasi dalam <strong>1-2 jam</strong> setelah upload bukti. Jika lebih dari 2 jam belum dikonfirmasi, hubungi customer service kami.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- SweetAlert2 untuk notifikasi -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.js"></script>

<script>
    // Toggle upload form berdasarkan pilihan pembayaran
    function toggleUploadForm() {
        const method = document.querySelector('input[name="payment_method"]:checked').value;
        const uploadProof = document.getElementById('uploadProof');
        const bankInfo = document.getElementById('bankInfo');
        const paymentProof = document.getElementById('paymentProof');

        if (method === 'bank_transfer') {
            uploadProof.classList.remove('hidden');
            bankInfo.classList.remove('hidden');
            paymentProof.required = true;
        } else {
            uploadProof.classList.add('hidden');
            bankInfo.classList.add('hidden');
            paymentProof.required = false;
            paymentProof.value = '';
        }
    }

    // Drag & Drop untuk upload
    const dropZone = document.getElementById('dropZone');
    const fileInput = document.getElementById('paymentProof');

    if (dropZone) {
        dropZone.addEventListener('click', () => fileInput.click());

        dropZone.addEventListener('dragover', (e) => {
            e.preventDefault();
            dropZone.classList.add('border-indigo-500', 'bg-indigo-200');
        });

        dropZone.addEventListener('dragleave', () => {
            dropZone.classList.remove('border-indigo-500', 'bg-indigo-200');
        });

        dropZone.addEventListener('drop', (e) => {
            e.preventDefault();
            dropZone.classList.remove('border-indigo-500', 'bg-indigo-200');
            fileInput.files = e.dataTransfer.files;
            updateFileName();
        });

        fileInput.addEventListener('change', updateFileName);
    }

    function updateFileName() {
        const fileName = fileInput.files[0]?.name || '';
        document.getElementById('fileName').textContent = fileName ? `✓ File dipilih: ${fileName}` : '';
    }

    // Form validation
    document.getElementById('paymentForm')?.addEventListener('submit', function(e) {
        const method = document.querySelector('input[name="payment_method"]:checked').value;
        const proof = document.getElementById('paymentProof');

        if (method === 'bank_transfer' && !proof.files.length) {
            e.preventDefault();
            Swal.fire({
                icon: 'warning',
                title: 'Upload Bukti Pembayaran!',
                text: 'Silakan upload bukti pembayaran untuk metode transfer bank',
                confirmButtonText: 'OK'
            });
            return false;
        }
    });

    // Inisialisasi toggle form saat page load
    document.addEventListener('DOMContentLoaded', toggleUploadForm);

    // Copy to clipboard untuk rekening
    document.getElementById('rekening')?.addEventListener('click', function() {
        navigator.clipboard.writeText(this.textContent);
        Swal.fire({
            icon: 'success',
            title: 'Tersalin!',
            text: 'Nomor rekening sudah disalin ke clipboard',
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 2000
        });
    });

    // Show success message jika ada
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '{{ session('success') }}',
            confirmButtonText: 'OK'
        }).then((result) => {
            @if(session('redirect'))
                window.location.href = '{{ session('redirect') }}';
            @endif
        });
    @endif

    @if(session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Terjadi Kesalahan!',
            text: '{{ session('error') }}',
            confirmButtonText: 'OK'
        });
    @endif
</script>

@endsection
