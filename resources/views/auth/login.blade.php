@extends('layouts.app')

@section('title', 'Login - Brun Pedia')

@section('content')
    <div class="max-w-md mx-auto py-12">
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <!-- Header -->
            <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-8 py-8 text-center">
                <h1 class="text-3xl font-bold text-white mb-2">🔐 Login</h1>
                <p class="text-blue-100">Masuk ke akun Anda untuk berbelanja buku favorit</p>
            </div>

            <!-- Form -->
            <form action="/login" method="POST" class="px-8 py-8">
                @csrf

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
                        placeholder="Masukkan password Anda"
                        class="w-full px-4 py-3 rounded-lg border-2 {{ $errors->has('password') ? 'border-red-500' : 'border-gray-300' }} focus:outline-none focus:border-blue-500 transition"
                    >
                    @error('password')
                        <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Error Messages -->
                @if($errors->any() && !$errors->has('email') && !$errors->has('password'))
                    <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
                        @foreach($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <!-- Remember Me -->
                <div class="mb-6 flex items-center">
                    <input type="checkbox" id="remember" name="remember" class="w-4 h-4 text-blue-600 rounded focus:ring-blue-500">
                    <label for="remember" class="ml-2 text-gray-700">Ingat saya</label>
                </div>

                <!-- Submit Button -->
                <button
                    type="submit"
                    class="w-full bg-gradient-to-r from-blue-600 to-blue-700 text-white font-bold py-3 rounded-lg hover:from-blue-700 hover:to-blue-800 transition"
                >
                    Login
                </button>

                <!-- Links -->
                <div class="mt-6 space-y-2 text-center">
                    <p class="text-gray-600">
                        Belum punya akun? 
                        <a href="/register" class="text-blue-600 font-semibold hover:text-blue-700">Daftar di sini</a>
                    </p>
                    <p>
                        <a href="#" class="text-blue-600 font-semibold text-sm hover:text-blue-700">Lupa password?</a>
                    </p>
                </div>
            </form>
        </div>

        <!-- Demo Accounts Info -->
        <div class="mt-6 bg-green-50 rounded-lg p-4 border-l-4 border-green-600">
            <p class="text-gray-700 text-sm font-semibold mb-2">📌 Akun Test (untuk testing):</p>
            <div class="space-y-1 text-sm text-gray-600">
                <p><strong>Admin:</strong> admin@bukupedia.com / password123</p>
                <p><strong>User:</strong> user@example.com / password123</p>
            </div>
        </div>
    </div>
@endsection
