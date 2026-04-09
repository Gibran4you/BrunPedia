<!-- Footer Component -->
<footer class="bg-gray-800 text-white mt-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Brand -->
            <div>
                <h3 class="text-lg font-bold mb-4">📚 Brun Pedia</h3>
                <p class="text-gray-400">Toko buku online terlengkap dengan berbagai kategori dan koleksi terbaik untuk semua kalangan pembaca.</p>
            </div>

            <!-- Navigation -->
            <div>
                <h3 class="text-lg font-bold mb-4">Navigasi</h3>
                <ul class="text-gray-400 space-y-2">
                    <li><a href="{{ route('landing') }}" class="hover:text-white transition">Home</a></li>
                    <li><a href="{{ route('katalog.index') }}" class="hover:text-white transition">Katalog Buku</a></li>
                    <li><a href="#" class="hover:text-white transition">Tentang Kami</a></li>
                    <li><a href="#" class="hover:text-white transition">Hubungi Kami</a></li>
                </ul>
            </div>

            <!-- Contact -->
            <div>
                <h3 class="text-lg font-bold mb-4">Kontak</h3>
                <ul class="text-gray-400 space-y-2">
                    <li>📧 Email: info@bukupedia.com</li>
                    <li>📞 Telp: 081234567890</li>
                    <li>📍 Alamat: Jl. Buku No. 123, Jakarta</li>
                </ul>
            </div>
        </div>

        <!-- Divider -->
        <div class="border-t border-gray-700 mt-8 pt-8">
            <!-- Social Media -->
            <div class="flex justify-center space-x-6 mb-4">
                <a href="#" class="text-gray-400 hover:text-white transition">Facebook</a>
                <a href="#" class="text-gray-400 hover:text-white transition">Twitter</a>
                <a href="#" class="text-gray-400 hover:text-white transition">Instagram</a>
            </div>

            <!-- Copyright -->
            <div class="text-center text-gray-400">
                <p>&copy; 2026 Brun Pedia. All rights reserved. | <a href="#" class="hover:text-white">Privacy Policy</a> | <a href="#" class="hover:text-white">Terms of Service</a></p>
            </div>
        </div>
    </div>
</footer>
