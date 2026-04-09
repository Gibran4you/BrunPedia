# 📁 Struktur Folder & Views - Brun Pedia

Dokumentasi lengkap tentang cara mengorganisir struktur folder views di aplikasi Brun Pedia untuk memastikan navbar muncul di semua halaman dan kode tetap rapi.

---

## 📂 **Struktur Folder Resources/Views**

```
resources/views/
│
├── layouts/
│   ├── app.blade.php              ← Layout utama user (dengan navbar & footer)
│   └── admin.blade.php            ← Layout admin (future)
│
├── user/                          ← Semua halaman user
│   ├── home.blade.php             ← Landing page
│   ├── books/
│   │   ├── index.blade.php        ← Katalog buku
│   │   └── show.blade.php         ← Detail buku
│   └── cart/
│       └── index.blade.php        ← Keranjang belanja
│
├── auth/                          ← Halaman autentikasi
│   ├── login.blade.php            ← Halaman login
│   └── register.blade.php         ← Halaman register
│
└── admin/                         ← Halaman admin (future)
    ├── dashboard.blade.php
    ├── books/
    │   ├── index.blade.php
    │   ├── create.blade.php
    │   └── edit.blade.php
    ├── orders/
    │   └── index.blade.php
    └── customers/
        └── index.blade.php
```

---

## 🎯 **Alur Kerja Folder Structure**

### **1. Layout Files** (`resources/views/layouts/`)

**Fungsi:**

- Menyimpan template utama yang digunakan oleh multiple pages
- Menghindari penulisan repetitif navbar, footer, dll
- Memudahkan update design di satu tempat

**Contoh: `app.blade.php`** (Layout User)

```blade
<!-- Header (Navbar) -->
<nav class="...">
    ...navbar...
</nav>

<!-- Flash Messages -->
@if(session('success'))
    ...
@endif

<!-- Main Content (diganti sesuai page) -->
<div class="max-w-7xl mx-auto">
    @yield('content')
</div>

<!-- Footer -->
<footer>
    ...footer...
</footer>
```

### **2. User Pages** (`resources/views/user/`)

**Halaman-halaman yang dilihat customer:**

#### **user/home.blade.php** (Landing Page)

```blade
@extends('layouts.app')    ← Extend layout user

@section('title', 'Home - Brun Pedia')

@section('content')
    <!-- Hero section, featured books, categories, dll -->
@endsection
```

#### **user/books/index.blade.php** (Katalog)

```blade
@extends('layouts.app')    ← Extend layout user
@section('title', 'Katalog Buku - Brun Pedia')
@section('content')
    <!-- Filter sidebar, books grid, pagination -->
@endsection
```

#### **user/books/show.blade.php** (Detail Buku)

```blade
@extends('layouts.app')    ← Extend layout user
@section('title', $book->title . ' - Brun Pedia')
@section('content')
    <!-- Book details, quantity selector, add to cart button -->
@endsection
```

#### **user/cart/index.blade.php** (Keranjang)

```blade
@extends('layouts.app')    ← Extend layout user
@section('title', 'Keranjang Belanja - Brun Pedia')
@section('content')
    <!-- Cart items, summary, checkout button -->
@endsection
```

### **3. Auth Pages** (`resources/views/auth/`)

**Halaman login & register** (bisa extend layout app atau layout khusus)

```blade
@extends('layouts.app')    ← Bisa extend layout app

@section('title', 'Login - Brun Pedia')
@section('content')
    <!-- Form login -->
@endsection
```

### **4. Admin Pages** (`resources/views/admin/`) [FUTURE]

**Halaman admin panel** (extend layout admin yang berbeda)

```blade
@extends('layouts.admin')  ← Extend layout admin (sidebar, admin menu)

@section('title', 'Admin Dashboard')
@section('content')
    <!-- Admin dashboard, CRUD forms, reports -->
@endsection
```

---

## 🔗 **Cara Kerja Navbar di Semua Halaman**

### **Struktur Navbar**

File: `resources/views/layouts/app.blade.php`

```blade
<nav class="navbar">
    <!-- Logo -->
    <a href="/">📚 Brun Pedia</a>

    <!-- Nav Links -->
    <a href="/">Home</a>
    <a href="/books">Katalog</a>

    <!-- Search Box -->
    <form action="/books" method="GET">
        <input type="text" name="search" placeholder="...">
    </form>

    <!-- Cart Icon (Dynamic) -->
    @auth
        <a href="/cart">🛒 ({{ auth()->user()->cartItems()->count() }})</a>
    @endauth

    <!-- User Menu -->
    @auth
        <div>
            <span>👤 {{ auth()->user()->name }}</span>
            <a href="#">Riwayat Pesanan</a>
            <a href="#" onclick="logout()">Logout</a>
        </div>
    @else
        <a href="/login">Login</a>
        <a href="/register">Register</a>
    @endauth
</nav>

<!-- Main Content (diganti-ganti per page) -->
<div class="main">
    @yield('content')
</div>

<!-- Footer -->
<footer>...</footer>
```

### **Cara Navbar Muncul di Setiap Halaman**

```
1. User buka halaman /
   ↓
2. Router mengarahkan ke HomeController@index
   ↓
3. Controller return view('user.home', ...)
   ↓
4. user/home.blade.php --> @extends('layouts.app')
   ↓
5. Navbar dari layouts/app.blade.php ditampilkan
   ↓
6. Content dari user/home.blade.php di-yield ke @yield('content')
   ↓
7. Browser menerima HTML lengkap: navbar + content + footer
```

---

## 🚀 **Membuat Halaman Baru**

### **Step 1: Create View File**

```bash
# Misal buat halaman "Tentang Kami"
touch resources/views/user/about.blade.php
```

### **Step 2: Isi View dengan Blade**

```blade
@extends('layouts.app')

@section('title', 'Tentang Kami - Brun Pedia')

@section('content')
    <div class="container">
        <h1>Tentang Brun Pedia</h1>
        <p>Deskripsi panjang tentang toko buku kami...</p>
    </div>
@endsection
```

### **Step 3: Buat Route**

```php
// routes/web.php
Route::get('/about', function() {
    return view('user.about');
});

// ATAU dengan controller
Route::get('/about', [PagesController::class, 'about'])->name('about');
```

### **Step 4: Navbar otomatis muncul!**

✅ Navbar dari `layouts/app.blade.php` sudah ada
✅ Content dari `user/about.blade.php` ditampilkan
✅ Footer dari layout juga muncul

---

## 📋 **Controller - View Mapping**

### **HomeController**

```php
// HomeController.php
public function index() {
    $featured Books = Book::latest()->take(6)->get();
    return view('user.home', compact('featuredBooks'));
    // ✅ Menunjuk ke resources/views/user/home.blade.php
}
```

### **BookController**

```php
// BookController.php
public function index(Request $request) {
    $books = Book::paginate(12);
    return view('user.books.index', compact('books'));
    // ✅ Menunjuk ke resources/views/user/books/index.blade.php
}

public function show($id) {
    $book = Book::find($id);
    return view('user.books.show', compact('book'));
    // ✅ Menunjuk ke resources/views/user/books/show.blade.php
}
```

### **CartController**

```php
// CartController.php
public function index() {
    $cartItems = auth()->user()->cartItems()->get();
    return view('user.cart.index', compact('cartItems'));
    // ✅ Menunjuk ke resources/views/user/cart/index.blade.php
}
```

### **AuthController**

```php
// AuthController.php
public function showLogin() {
    return view('auth.login');
    // ✅ Menunjuk ke resources/views/auth/login.blade.php
}

public function showRegister() {
    return view('auth.register');
    // ✅ Menunjuk ke resources/views/auth/register.blade.php
}
```

---

## 🔄 **Best Practices**

### **1. Gunakan Naming Convention yang Konsisten**

```
✅ Baik:
   resources/views/user/books/index.blade.php
   resources/views/user/cart/index.blade.php
   resources/views/auth/login.blade.php

❌ Buruk:
   resources/views/books-index.blade.php
   resources/views/user-cart.blade.php
   resources/views/Auth/login.blade.php (mixing cases)
```

### **2. Folder Sesuai Module**

```
✅ Group by module:
   user/ (landing, books, cart)
   auth/ (login, register)
   admin/ (dashboard, CRUD)

❌ Flat structure:
   views/home.blade.php
   views/books-index.blade.php
   views/cart-index.blade.php
   (Berantakan saat berkembang)
```

### **3. Extend Layout yang Tepat**

```
✅ User pages:
   @extends('layouts.app')  ← User layout

✅ Admin pages:
   @extends('layouts.admin')  ← Admin layout

❌ Mixing:
   User page extend admin layout → BURUK
```

### **4. Gunakan @section untuk Dynamic Content**

```blade
<!-- layouts/app.blade.php -->
<title>@yield('title', 'Brun Pedia')</title>

<!-- user/home.blade.php -->
@section('title', 'Home - Brun Pedia')

<!-- user/books/index.blade.php -->
@section('title', 'Katalog Buku - Brun Pedia')

Result: Browser title berubah sesuai halaman
```

---

## 📊 **File Overview**

| File                       | Fungsi                    | Extend Layout  |
| -------------------------- | ------------------------- | -------------- |
| layouts/app.blade.php      | Layout user (with navbar) | -              |
| user/home.blade.php        | Landing page              | app            |
| user/books/index.blade.php | Katalog buku              | app            |
| user/books/show.blade.php  | Detail buku               | app            |
| user/cart/index.blade.php  | Keranjang belanja         | app            |
| auth/login.blade.php       | Form login                | app            |
| auth/register.blade.php    | Form register             | app            |
| admin/dashboard.blade.php  | Admin dashboard           | admin (future) |

---

## 🧪 **Test Navbar Muncul**

```
1. Buka http://localhost:8000
   ✅ Navbar muncul di landing page

2. Klik "Katalog"
   ✅ Navbar masih muncul di halaman katalog

3. Klik detail buku
   ✅ Navbar masih muncul di halaman detail

4. Login, klik "Keranjang"
   ✅ Navbar muncul dengan cart icon di keranjang

Jika navbar hilang di salah satu halaman:
→ Check apakah view file punya @extends('layouts.app')
→ Check apakah folder path benar
→ Check apakah controller menunjuk ke view dengan path benar
```

---

## 💡 **Tips Troubleshooting**

### **Navbar tidak muncul?**

```
1. Cek file view sudah @extends('layouts.app')
2. Cek controller return view dengan path yang tepat
3. Run: php artisan config:cache
4. Clear browser cache (Ctrl+Shift+Delete)
5. Check console untuk error (F12)
```

### **Footer muncul di tempat yang salah?**

```
1. Buka layouts/app.blade.php
2. Pastikan @yield('content') di tempat yang tepat
3. @yield('content') sebelum footer
```

### **CSS/JS tidak load?**

```
1. Pastikan Tailwind CSS di <head> layout
2. Check di Firefox/Chrome: Inspect > Network
3. Lihat apakah CSS file ter-load (200 status)
```

---

## ⏭️ **Langkah Berikutnya**

1. ✅ Reorganisir view ke folder user/
2. ✅ Update controller untuk point ke view yang benar
3. ⏭️ Buat layout admin terpisah (untuk admin panel)
4. ⏭️ Buat halaman checkout
5. ⏭️ Buat admin dashboard & CRUD buku

---

Struktur folder sudah rapi dan navbar akan muncul di semua halaman! 🎉
