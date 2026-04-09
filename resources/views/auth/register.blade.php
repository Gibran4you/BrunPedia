@extends('layouts.app')

@section('title', 'Register - Brun Pedia')

@section('content')
    <div class="max-w-md mx-auto py-12">
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <!-- Header -->
            <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-8 py-8 text-center">
                <h1 class="text-3xl font-bold text-white mb-2">📚 Daftar</h1>
                <p class="text-blue-100">Buat akun untuk memulai belanja buku</p>
            </div>

            <!-- Form -->
            <form action="/register" method="POST" class="px-8 py-8">
                @csrf

                <!-- Name Input -->
                <div class="mb-6">
                    <label for="name" class="block text-gray-700 font-semibold mb-2">Nama Lengkap</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Masukkan nama Anda"
                        class="w-full px-4 py-3 rounded-lg border-2 {{ $errors->has('name') ? 'border-red-500' : 'border-gray-300' }} focus:outline-none focus:border-blue-500 transition"
                    >
                    @error('name')
                        <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email Input -->
                <div class="mb-6">
                    <label for="email" class="block text-gray-700 font-semibold mb-2">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Masukkan email Anda"
                        class="w-full px-4 py-3 rounded-lg border-2 {{ $errors->has('email') ? 'border-red-500' : 'border-gray-300' }} focus:outline-none focus:border-blue-500 transition"
                    >
                    @error('email')
                        <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password Input -->
                <div class="mb-6">
                    <label for="password" class="block text-gray-700 font-semibold mb-2">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Minimal 6 karakter"
                        class="w-full px-4 py-3 rounded-lg border-2 {{ $errors->has('password') ? 'border-red-500' : 'border-gray-300' }} focus:outline-none focus:border-blue-500 transition"
                    >
                    @error('password')
                        <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password Confirmation -->
                <div class="mb-6">
                    <label for="password_confirmation" class="block text-gray-700 font-semibold mb-2">Konfirmasi Password</label>
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Ulangi password Anda"
                        class="w-full px-4 py-3 rounded-lg border-2 {{ $errors->has('password') ? 'border-red-500' : 'border-gray-300' }} focus:outline-none focus:border-blue-500 transition"
                    >
                </div>

                <!-- Submit Button -->
                <button
                    type="submit"
                    class="w-full bg-gradient-to-r from-blue-600 to-blue-700 text-white font-bold py-3 rounded-lg hover:from-blue-700 hover:to-blue-800 transition"
                >
                    Daftar Sekarang
                </button>

                <!-- Login Link -->
                <div class="mt-6 text-center">
                    <p class="text-gray-600">Sudah punya akun? 
                        <a href="/login" class="text-blue-600 font-semibold hover:text-blue-700">Login di sini</a>
                    </p>
                </div>
            </form>
        </div>

        <!-- Info Box -->
        <div class="mt-6 bg-blue-50 rounded-lg p-4 border-l-4 border-blue-600">
            <p class="text-gray-700 text-sm">
                <strong>💡 Tips:</strong> Gunakan email yang valid agar Anda bisa login dan menerima notifikasi pesanan.
            </p>
        </div>
    </div>
@endsection
