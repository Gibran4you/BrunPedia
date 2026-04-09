@extends('layouts.guest')

@section('title', 'Tentang Kami - Buku Pedia')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Hero Section -->
    <div class="bg-gradient-to-r from-blue-600 to-blue-800 text-white rounded-xl py-12 sm:py-16 mb-12 shadow-lg">
        <div class="px-6 sm:px-8 lg:px-12">
            <h1 class="text-3xl sm:text-4xl md:text-5xl font-bold mb-4">ℹ️ Tentang Buku Pedia</h1>
            <p class="text-lg sm:text-xl text-blue-100">Marketplace buku online terpercaya untuk pecinta membaca</p>
        </div>
    </div>

    <!-- Main Content -->
    <main>
        <!-- About Section -->
        <section class="mb-12">
            <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-8">👋 Siapa Kami?</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
                <div>
                    <p class="text-gray-700 text-lg leading-relaxed mb-4">
                        <strong>Buku Pedia</strong> adalah platform e-commerce terkemuka yang berdedikasi untuk menyediakan akses mudah ke koleksi buku terlengkap di Indonesia. Kami memahami bahwa membaca adalah investasi terbaik untuk pengetahuan, hiburan, dan pengembangan diri.
                    </p>
                    <p class="text-gray-700 text-lg leading-relaxed">
                        Dengan visi menjadi jembatan antara penulis, penerbit, dan pembaca, Buku Pedia hadir untuk memudahkan setiap orang menemukan buku impian mereka dengan harga terjangkau, koleksi lengkap, dan pengiriman cepat ke seluruh nusantara.
                    </p>
                </div>
                <div class="bg-gradient-to-br from-blue-100 to-blue-50 rounded-lg p-6 shadow-md">
                    <div class="text-center">
                        <div class="text-9xl mb-4">📚</div>
                        <p class="text-gray-700 font-semibold">Platform Terpercaya untuk Pecinta Buku</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Mission & Vision -->
        <section class="mb-12">
            <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-8">🎯 Misi & Visi</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="bg-white p-8 rounded-lg shadow-md border-l-4 border-blue-600 hover:shadow-lg transition">
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">🎯 Misi Kami</h3>
                    <ul class="text-gray-700 space-y-3 text-lg">
                        <li class="flex items-start gap-3">
                            <span class="text-blue-600 flex-shrink-0">✓</span>
                            <span>Menyediakan koleksi buku terlengkap dan terkini</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="text-blue-600 flex-shrink-0">✓</span>
                            <span>Memberikan harga kompetitif dan terjangkau</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="text-blue-600 flex-shrink-0">✓</span>
                            <span>Memberikan pelayanan terbaik kepada pelanggan</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="text-blue-600 flex-shrink-0">✓</span>
                            <span>Mempromosikan budaya membaca di Indonesia</span>
                        </li>
                    </ul>
                </div>
                <div class="bg-white p-8 rounded-lg shadow-md border-l-4 border-green-600 hover:shadow-lg transition">
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">🚀 Visi Kami</h3>
                    <ul class="text-gray-700 space-y-3 text-lg">
                        <li class="flex items-start gap-3">
                            <span class="text-green-600 flex-shrink-0">✓</span>
                            <span>Menjadi marketplace buku nomor 1 di Indonesia</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="text-green-600 flex-shrink-0">✓</span>
                            <span>Membangun komunitas pembaca yang aktif & engaged</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="text-green-600 flex-shrink-0">✓</span>
                            <span>Mendukung pertumbuhan industri penerbitan lokal</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="text-green-600 flex-shrink-0">✓</span>
                            <span>Memberikan pengalaman berbelanja yang menyenangkan</span>
                        </li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- Values Section -->
        <section class="mb-12">
            <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-8">💎 Nilai-Nilai Kami</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="text-center p-6 bg-white rounded-lg shadow-md hover:shadow-lg transition">
                    <div class="text-5xl mb-3">💡</div>
                    <h3 class="font-bold text-gray-900 mb-2 text-lg">Inovasi</h3>
                    <p class="text-gray-600">Terus berinovasi untuk memberikan pengalaman digital terbaik</p>
                </div>
                <div class="text-center p-6 bg-white rounded-lg shadow-md hover:shadow-lg transition">
                    <div class="text-5xl mb-3">🤝</div>
                    <h3 class="font-bold text-gray-900 mb-2 text-lg">Kepercayaan</h3>
                    <p class="text-gray-600">Membangun hubungan jangka panjang dengan pelanggan</p>
                </div>
                <div class="text-center p-6 bg-white rounded-lg shadow-md hover:shadow-lg transition">
                    <div class="text-5xl mb-3">⭐</div>
                    <h3 class="font-bold text-gray-900 mb-2 text-lg">Kualitas</h3>
                    <p class="text-gray-600">Komitmen pada standar kualitas tertinggi</p>
                </div>
                <div class="text-center p-6 bg-white rounded-lg shadow-md hover:shadow-lg transition">
                    <div class="text-5xl mb-3">🌍</div>
                    <h3 class="font-bold text-gray-900 mb-2 text-lg">Keberlanjutan</h3>
                    <p class="text-gray-600">Peduli terhadap lingkungan dan masyarakat</p>
                </div>
            </div>
        </section>

        <!-- Why Choose Us -->
        <section class="mb-12">
            <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-8">✨ Kenapa Memilih Kami?</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="flex gap-4 p-6 bg-white rounded-lg shadow-md hover:shadow-lg transition">
                    <div class="text-4xl flex-shrink-0">📦</div>
                    <div>
                        <h3 class="font-bold text-gray-900 mb-2 text-lg">Pengiriman Cepat</h3>
                        <p class="text-gray-600">Pengiriman ke seluruh Indonesia dengan jaminan tepat waktu</p>
                    </div>
                </div>
                <div class="flex gap-4 p-6 bg-white rounded-lg shadow-md hover:shadow-lg transition">
                    <div class="text-4xl flex-shrink-0">💰</div>
                    <div>
                        <h3 class="font-bold text-gray-900 mb-2 text-lg">Harga Terjangkau</h3>
                        <p class="text-gray-600">Harga kompetitif dengan berbagai promosi menarik</p>
                    </div>
                </div>
                <div class="flex gap-4 p-6 bg-white rounded-lg shadow-md hover:shadow-lg transition">
                    <div class="text-4xl flex-shrink-0">🛡️</div>
                    <div>
                        <h3 class="font-bold text-gray-900 mb-2 text-lg">Transaksi Aman</h3>
                        <p class="text-gray-600">Sistem pembayaran terenkripsi dan terpercaya</p>
                    </div>
                </div>
                <div class="flex gap-4 p-6 bg-white rounded-lg shadow-md hover:shadow-lg transition">
                    <div class="text-4xl flex-shrink-0">📚</div>
                    <div>
                        <h3 class="font-bold text-gray-900 mb-2 text-lg">Koleksi Lengkap</h3>
                        <p class="text-gray-600">Ribuan judul buku dari berbagai kategori & penulis</p>
                    </div>
                </div>
                <div class="flex gap-4 p-6 bg-white rounded-lg shadow-md hover:shadow-lg transition">
                    <div class="text-4xl flex-shrink-0">⭐</div>
                    <div>
                        <h3 class="font-bold text-gray-900 mb-2 text-lg">Review & Rating</h3>
                        <p class="text-gray-600">Baca ulasan dari pembeli lain sebelum membeli</p>
                    </div>
                </div>
                <div class="flex gap-4 p-6 bg-white rounded-lg shadow-md hover:shadow-lg transition">
                    <div class="text-4xl flex-shrink-0">💬</div>
                    <div>
                        <h3 class="font-bold text-gray-900 mb-2 text-lg">Customer Support</h3>
                        <p class="text-gray-600">Tim support siap membantu 24/7</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Statistics Section -->
        <section class="mb-12">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <div class="bg-gradient-to-br from-blue-500 to-blue-600 text-white p-6 rounded-lg text-center shadow-md">
                    <p class="text-4xl font-bold mb-2">10K+</p>
                    <p class="text-blue-100">Judul Buku</p>
                </div>
                <div class="bg-gradient-to-br from-green-500 to-green-600 text-white p-6 rounded-lg text-center shadow-md">
                    <p class="text-4xl font-bold mb-2">50K+</p>
                    <p class="text-green-100">Pembeli Puas</p>
                </div>
                <div class="bg-gradient-to-br from-purple-500 to-purple-600 text-white p-6 rounded-lg text-center shadow-md">
                    <p class="text-4xl font-bold mb-2">1000+</p>
                    <p class="text-purple-100">Penjual</p>
                </div>
                <div class="bg-gradient-to-br from-orange-500 to-orange-600 text-white p-6 rounded-lg text-center shadow-md">
                    <p class="text-4xl font-bold mb-2">⭐ 4.8</p>
                    <p class="text-orange-100">Rating</p>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="bg-gradient-to-r from-blue-600 to-blue-800 text-white rounded-lg p-8 md:p-12 text-center mb-12 shadow-lg">
            <h2 class="text-2xl md:text-3xl font-bold mb-4">Mulai Jelajahi Koleksi Buku Kami</h2>
            <p class="text-lg mb-6 text-blue-100">Temukan buku favorit Anda dan nikmati pengalaman berbelanja yang menyenangkan</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('katalog.index') }}" class="bg-white text-blue-600 px-6 py-3 rounded-lg font-semibold hover:bg-blue-50 transition">
                    🛒 Jelajahi Katalog
                </a>
                @guest
                <a href="{{ route('register') }}" class="bg-blue-500 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-400 transition border border-white">
                    📝 Daftar Sekarang
                </a>
                @endguest
            </div>
        </section>
    </main>
</div>

<style>
    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    section {
        animation: slideUp 0.6s ease-out;
    }
</style>
@endsection
