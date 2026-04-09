@extends('layouts.guest')

@section('title', 'Hubungi Kami - Buku Pedia')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Hero Section -->
    <div class="bg-gradient-to-r from-blue-600 to-blue-800 text-white rounded-xl py-12 sm:py-16 mb-12 shadow-lg">
        <div class="px-6 sm:px-8 lg:px-12">
            <h1 class="text-3xl sm:text-4xl md:text-5xl font-bold mb-4">📞 Hubungi Kami</h1>
            <p class="text-lg sm:text-xl text-blue-100">Kami siap membantu Anda 24/7 dengan pertanyaan atau masukan</p>
        </div>
    </div>

    <!-- Main Content -->
    <main>
        <!-- Contact Methods -->
        <section class="mb-12">
            <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-8">Cara Menghubungi Kami</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Email -->
                <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition">
                    <div class="text-4xl mb-4">✉️</div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Email</h3>
                    <p class="text-gray-600 mb-2"><strong>info@bukupedia.com</strong></p>
                    <p class="text-gray-600 mb-2">support@bukupedia.com</p>
                    <p class="text-sm text-gray-500">⏱️ Balas dalam 24 jam</p>
                </div>

                <!-- Phone -->
                <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition">
                    <div class="text-4xl mb-4">📞</div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Telepon</h3>
                    <p class="text-gray-600 mb-2"><strong>+62 800 1234 5678</strong></p>
                    <p class="text-gray-600 mb-2">+62 21 9999 8888</p>
                    <p class="text-sm text-gray-500">Senin-Jumat: 08:00-17:00 WIB</p>
                </div>

                <!-- Location -->
                <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition">
                    <div class="text-4xl mb-4">📍</div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Lokasi Kantor</h3>
                    <p class="text-gray-600 mb-2">Jalan Buku Raya No. 123</p>
                    <p class="text-gray-600 mb-2">Jakarta Pusat 12000</p>
                    <p class="text-sm text-gray-500">🇮🇩 Indonesia</p>
                </div>
            </div>
        </section>

        <!-- Contact Form & Social Media -->
        <section class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-12">
            <!-- Contact Form -->
            <div class="bg-white p-8 rounded-lg shadow-md">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">✍️ Kirim Pesan</h2>
                <form action="{{ route('contact.send') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap</label>
                        <input type="text" name="name" placeholder="Nama Anda" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                        <input type="email" name="email" placeholder="Email Anda" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nomor Telepon</label>
                        <input type="tel" name="phone" placeholder="+62 xxx xxxx xxxx" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Subjek</label>
                        <select name="subject" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition" required>
                            <option value="">Pilih Subjek</option>
                            <option value="general">Pertanyaan Umum</option>
                            <option value="product">Keluhan Produk</option>
                            <option value="shipping">Keluhan Pengiriman</option>
                            <option value="feedback">Saran & Masukan</option>
                            <option value="other">Lainnya</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Pesan</label>
                        <textarea name="message" placeholder="Tulis pesan Anda di sini..." rows="5" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition" required></textarea>
                    </div>

                    <button type="submit" class="w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition">
                        📤 Kirim Pesan
                    </button>
                </form>
            </div>

            <!-- Social Media & Business Hours -->
            <div class="space-y-6">
                <!-- Social Media -->
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">🌐 Ikuti Kami</h3>
                    <p class="text-gray-600 mb-4">Dapatkan update terbaru dari media sosial kami</p>
                    <div class="flex gap-4">
                        <a href="https://facebook.com/bukupedia" target="_blank" class="w-12 h-12 bg-blue-600 text-white rounded-full flex items-center justify-center hover:bg-blue-700 transition text-lg font-bold" title="Facebook">f</a>
                        <a href="https://twitter.com/bukupedia" target="_blank" class="w-12 h-12 bg-sky-400 text-white rounded-full flex items-center justify-center hover:bg-sky-500 transition text-lg" title="Twitter">𝕏</a>
                        <a href="https://instagram.com/bukupedia" target="_blank" class="w-12 h-12 bg-pink-600 text-white rounded-full flex items-center justify-center hover:bg-pink-700 transition" title="Instagram">📷</a>
                        <a href="https://wa.me/6280012345678" target="_blank" class="w-12 h-12 bg-green-600 text-white rounded-full flex items-center justify-center hover:bg-green-700 transition text-lg" title="WhatsApp">💬</a>
                    </div>
                </div>

                <!-- Business Hours -->
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">🕐 Jam Operasional</h3>
                    <ul class="space-y-3 text-gray-700">
                        <li class="flex justify-between items-center border-b pb-2">
                            <span>Senin - Jumat</span>
                            <span class="font-semibold bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm">08:00 - 17:00</span>
                        </li>
                        <li class="flex justify-between items-center border-b pb-2">
                            <span>Sabtu</span>
                            <span class="font-semibold bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm">09:00 - 15:00</span>
                        </li>
                        <li class="flex justify-between items-center border-b pb-2">
                            <span>Minggu</span>
                            <span class="font-semibold bg-red-100 text-red-800 px-3 py-1 rounded-full text-sm">Tutup</span>
                        </li>
                        <li class="flex justify-between items-center">
                            <span>Hari Libur Nasional</span>
                            <span class="font-semibold bg-red-100 text-red-800 px-3 py-1 rounded-full text-sm">Tutup</span>
                        </li>
                    </ul>
                </div>

                <!-- FAQ -->
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">❓ FAQ</h3>
                    <p class="text-gray-600 mb-4">Punya pertanyaan umum? Cek halaman FAQ kami untuk jawaban cepat.</p>
                    <a href="#" class="inline-flex items-center text-blue-600 font-semibold hover:text-blue-700 transition">
                        Lihat FAQ →
                    </a>
                </div>
            </div>
        </section>

        <!-- Map Section -->
        <section class="mb-12">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">🗺️ Lokasi Kami</h2>
            <div class="bg-gray-300 rounded-lg overflow-hidden h-96 shadow-lg">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.269719435101!2d106.8272505!3d-6.175392!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f5ccf5ccf5cd%3A0x1234567890abcdef!2sJakarta%2C%20Indonesia!5e0!3m2!1sid!2sid!4v1234567890" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="bg-gradient-to-r from-blue-600 to-blue-800 text-white rounded-lg p-8 md:p-12 text-center mb-12 shadow-lg">
            <h2 class="text-2xl md:text-3xl font-bold mb-4">Terima Kasih Telah Menghubungi Kami! 🙏</h2>
            <p class="text-lg mb-6 text-blue-100">Kami sangat menghargai setiap pertanyaan, masukan, dan saran dari Anda</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('landing') }}" class="inline-block bg-white text-blue-600 px-6 py-3 rounded-lg font-semibold hover:bg-blue-50 transition">
                    ← Kembali ke Beranda
                </a>
                <a href="{{ route('katalog.index') }}" class="inline-block bg-blue-500 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-400 transition border border-white">
                    🛒 Jelajahi Katalog
                </a>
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
