@extends('layouts.dashboard')

@section('title', 'Profil - Brun Pedia')

@section('page-title', '👤 Profil Saya')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Profile Header Card -->
    <div class="bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 text-white rounded-2xl shadow-xl p-8 mb-8">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
            <div class="flex-1">
                <h2 class="text-4xl font-bold mb-2">{{ $user->name }}</h2>
                <p class="text-indigo-100 text-lg">{{ $user->email }}</p>
                <span class="inline-block mt-4 px-4 py-2 bg-white bg-opacity-20 text-white rounded-full text-sm font-semibold">
                    👤 {{ ucfirst($user->role) }}
                </span>
            </div>
            <div class="text-6xl opacity-40 mt-6 sm:mt-0">👤</div>
        </div>
    </div>

    <!-- Profile Info Section -->
    <div class="bg-white rounded-2xl shadow-lg p-8 mb-8 border border-gray-100">
        <h3 class="text-2xl font-bold text-gray-900 mb-6">Informasi Akun</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div class="bg-gradient-to-br from-blue-50 to-blue-50 rounded-xl p-5 border border-blue-200">
                <p class="text-sm text-gray-600 font-semibold uppercase tracking-wide mb-2">Nama Lengkap</p>
                <p class="text-xl font-bold text-gray-900">{{ $user->name }}</p>
            </div>
            <div class="bg-gradient-to-br from-indigo-50 to-indigo-50 rounded-xl p-5 border border-indigo-200">
                <p class="text-sm text-gray-600 font-semibold uppercase tracking-wide mb-2">Email</p>
                <p class="text-xl font-bold text-gray-900">{{ $user->email }}</p>
            </div>
            <div class="bg-gradient-to-br from-purple-50 to-purple-50 rounded-xl p-5 border border-purple-200">
                <p class="text-sm text-gray-600 font-semibold uppercase tracking-wide mb-2">Role</p>
                <p class="text-xl font-bold text-gray-900">{{ ucfirst($user->role) }}</p>
            </div>
            <div class="bg-gradient-to-br from-pink-50 to-pink-50 rounded-xl p-5 border border-pink-200">
                <p class="text-sm text-gray-600 font-semibold uppercase tracking-wide mb-2">Terdaftar Sejak</p>
                <p class="text-xl font-bold text-gray-900">{{ $user->created_at->format('d M Y') }}</p>
            </div>
        </div>
    </div>

    <!-- Tabs Navigation -->
    <div class="flex flex-col sm:flex-row gap-3 mb-8">
        <button onclick="showTab('edit-profile')" id="tab-profile-btn" class="flex-1 bg-gradient-to-r from-indigo-600 to-indigo-700 text-white px-6 py-4 rounded-xl font-bold text-base shadow-lg hover:shadow-xl transition-all transform hover:scale-105 flex items-center justify-center gap-2">
            ✎ Ubah Profil
        </button>
        <button onclick="showTab('change-password')" id="tab-password-btn" class="flex-1 bg-gray-200 text-gray-800 px-6 py-4 rounded-xl font-bold text-base hover:bg-gray-300 transition-all transform hover:scale-105 flex items-center justify-center gap-2">
            🔐 Ubah Password
        </button>
    </div>

    @if ($errors->any())
        <div class="bg-red-50 border-l-4 border-red-500 rounded-xl p-6 mb-8 shadow-md">
            <p class="text-red-800 font-bold mb-3 text-lg">❌ Terjadi kesalahan:</p>
            <ul class="text-red-700 space-y-2">
                @foreach ($errors->all() as $error)
                    <li class="flex items-start gap-2">
                        <span class="text-red-500 mt-1">•</span>
                        <span>{{ $error }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('success'))
        <div class="bg-green-50 border-l-4 border-green-500 rounded-xl p-6 mb-8 shadow-md">
            <p class="text-green-800 font-bold text-lg flex items-center gap-2">✅ {{ session('success') }}</p>
        </div>
    @endif

    <!-- Edit Profile Tab -->
    <div id="edit-profile" class="tab-content">
        <div class="bg-white rounded-2xl shadow-lg p-8 border border-gray-100">
            <h3 class="text-2xl font-bold text-gray-900 mb-8">Ubah Informasi Profil</h3>
            <form action="{{ route('profile.update') }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')
                
                <div>
                    <label for="name" class="block text-sm font-bold text-gray-700 mb-3">Nama Lengkap</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required class="w-full px-5 py-3 border-2 border-gray-200 rounded-lg focus:outline-none focus:border-indigo-600 focus:ring-2 focus:ring-indigo-200 transition text-base @error('name') border-red-500 @enderror">
                    @error('name')
                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="block text-sm font-bold text-gray-700 mb-3">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full px-5 py-3 border-2 border-gray-200 rounded-lg focus:outline-none focus:border-indigo-600 focus:ring-2 focus:ring-indigo-200 transition text-base @error('email') border-red-500 @enderror">
                    @error('email')
                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-col sm:flex-row gap-4 pt-4">
                    <button type="submit" class="flex-1 bg-gradient-to-r from-indigo-600 to-indigo-700 text-white px-6 py-4 rounded-lg hover:shadow-lg transition font-bold shadow-lg flex items-center justify-center gap-2">
                        💾 Simpan Perubahan
                    </button>
                    <button type="reset" class="flex-1 bg-gray-300 text-gray-800 px-6 py-4 rounded-lg hover:bg-gray-400 transition font-bold flex items-center justify-center gap-2">
                        ↺ Reset
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Change Password Tab -->
    <div id="change-password" class="tab-content hidden">
        <div class="bg-white rounded-2xl shadow-lg p-8 border border-gray-100">
            <h3 class="text-2xl font-bold text-gray-900 mb-8">Ubah Password</h3>
            <form action="{{ route('profile.change-password') }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')
                
                <div>
                    <label for="current_password" class="block text-sm font-bold text-gray-700 mb-3">Password Saat Ini</label>
                    <input type="password" id="current_password" name="current_password" required class="w-full px-5 py-3 border-2 border-gray-200 rounded-lg focus:outline-none focus:border-indigo-600 focus:ring-2 focus:ring-indigo-200 transition text-base @error('current_password') border-red-500 @enderror">
                    @error('current_password')
                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-bold text-gray-700 mb-3">Password Baru</label>
                    <input type="password" id="password" name="password" required class="w-full px-5 py-3 border-2 border-gray-200 rounded-lg focus:outline-none focus:border-indigo-600 focus:ring-2 focus:ring-indigo-200 transition text-base @error('password') border-red-500 @enderror">
                    @error('password')
                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-bold text-gray-700 mb-3">Konfirmasi Password Baru</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required class="w-full px-5 py-3 border-2 border-gray-200 rounded-lg focus:outline-none focus:border-indigo-600 focus:ring-2 focus:ring-indigo-200 transition text-base">
                </div>

                <div class="bg-gradient-to-br from-blue-50 to-blue-50 border-l-4 border-blue-600 rounded-xl p-6 text-sm text-blue-800">
                    <p class="font-bold mb-3 flex items-center gap-2">💡 Tips Password Kuat</p>
                    <ul class="list-disc list-inside space-y-2">
                        <li>Minimal 8 karakter</li>
                        <li>Gunakan huruf besar dan kecil</li>
                        <li>Sertakan angka dan simbol</li>
                        <li>Hindari informasi pribadi</li>
                    </ul>
                </div>

                <div class="flex flex-col sm:flex-row gap-4 pt-4">
                    <button type="submit" class="flex-1 bg-gradient-to-r from-amber-600 to-orange-600 text-white px-6 py-4 rounded-lg hover:shadow-lg transition font-bold shadow-lg flex items-center justify-center gap-2">
                        🔐 Ubah Password
                    </button>
                    <button type="reset" class="flex-1 bg-gray-300 text-gray-800 px-6 py-4 rounded-lg hover:bg-gray-400 transition font-bold flex items-center justify-center gap-2">
                        ↺ Reset
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function showTab(tabName) {
        // Hide all tabs
        document.querySelectorAll('.tab-content').forEach(tab => {
            tab.classList.add('hidden');
        });

        // Remove active state from all buttons
        document.querySelectorAll('[id^="tab-"]').forEach(btn => {
            btn.classList.remove('bg-gradient-to-r', 'from-indigo-600', 'to-indigo-700', 'text-white', 'shadow-lg');
            btn.classList.add('bg-gray-200', 'text-gray-800', 'hover:bg-gray-300');
        });

        // Show selected tab
        document.getElementById(tabName).classList.remove('hidden');

        // Mark button as active
        if (tabName === 'edit-profile') {
            document.getElementById('tab-profile-btn').classList.remove('bg-gray-200', 'text-gray-800', 'hover:bg-gray-300');
            document.getElementById('tab-profile-btn').classList.add('bg-gradient-to-r', 'from-indigo-600', 'to-indigo-700', 'text-white', 'shadow-lg');
        } else {
            document.getElementById('tab-password-btn').classList.remove('bg-gray-200', 'text-gray-800', 'hover:bg-gray-300');
            document.getElementById('tab-password-btn').classList.add('bg-gradient-to-r', 'from-indigo-600', 'to-indigo-700', 'text-white', 'shadow-lg');
        }
    }
</script>
@endsection
