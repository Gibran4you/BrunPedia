# 🎯 Sistem Role & Sidebar - Brun Pedia

## 📋 Overview

Website Brun Pedia sekarang memiliki sistem role yang komprehensif dengan 3 role utama: **User (Pembeli)**, **Seller (Penjual)**, dan **Admin**. Setiap role memiliki dashboard dan sidebar yang berbeda.

---

## 🏗️ Struktur Role

### 1. **USER (Pembeli)**

- **Route**: `/dashboard`, `/katalog`, `/cart`
- **Sidebar**: Warna Biru
- **Menu**:
    - 📊 Dashboard
    - 📚 Katalog
    - 🛒 Keranjang (dengan badge count)
    - 📦 Pesanan
    - 👤 Profil
    - 🚪 Logout

### 2. **SELLER (Penjual)**

- **Route**: `/seller/dashboard`, `/seller/books`, `/seller/orders`
- **Sidebar**: Warna Kuning
- **Menu**:
    - 📊 Dashboard
    - 📚 Kelola Buku
    - 📦 Pesanan
    - 📈 Laporan
    - 👤 Profil
    - 🚪 Logout

### 3. **ADMIN**

- **Route**: `/admin/dashboard`, `/admin/books`, `/admin/users`, `/admin/orders`
- **Sidebar**: Warna Merah
- **Menu**:
    - 📊 Dashboard
    - 👥 User
    - 👑 Penjual
    - 📚 Buku
    - 💳 Transaksi
    - 📈 Laporan
    - ⚙️ Setting
    - 🚪 Logout

---

## 🗺️ File Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Seller/
│   │   │   ├── DashboardController.php
│   │   │   ├── BookController.php
│   │   │   └── OrderController.php
│   │   ├── AuthController.php (updated)
│   │   ├── DashboardController.php (updated)
│   │   └── ...
│   └── Middleware/
│       ├── CheckRole.php (NEW)
│       └── ...
├── Models/
│   └── User.php (updated dengan role methods)
└── ...

resources/views/
├── components/
│   ├── sidebar-user.blade.php (NEW)
│   ├── sidebar-seller.blade.php (NEW)
│   ├── sidebar-admin.blade.php (NEW)
│   └── ...
├── layouts/
│   ├── dashboard.blade.php (NEW - main layout with sidebar)
│   └── ...
├── seller/ (NEW folder)
│   ├── dashboard.blade.php
│   ├── books/
│   │   └── index.blade.php
│   └── orders/
│       └── index.blade.php
└── pages/
    ├── dashboard.blade.php (updated)
    ├── admin/ (updated)
    └── ...

routes/
└── web.php (fully refactored dengan role middleware)

bootstrap/
└── app.php (middleware registered)

database/
└── migrations/
    └── 2024_01_02_000009_update_role_enum_to_users_table.php (NEW)
```

---

## 🔐 Middleware Configuration

### CheckRole Middleware

File: `app/Http/Middleware/CheckRole.php`

```php
Route::middleware(['auth', 'role:user'])->group(...);  // Hanya user/pembeli
Route::middleware(['auth', 'role:seller'])->group(...); // Hanya seller/penjual
Route::middleware(['auth', 'role:admin'])->group(...);  // Hanya admin
```

Jika user tidak memiliki role yang sesuai, akan redirect ke `/` dengan error message.

---

## 🛣️ Complete Routes

### Public Routes

```
GET  /                          Landing Page
GET  /katalog                   Catalog Listing
GET  /katalog/{id}              Book Detail
GET  /books                     Catalog (backward compatibility)
GET  /books/{id}                Book Detail (backward compatibility)
GET  /login                     Login Form
POST /login                     Login Process
GET  /register                  Register Form
POST /register                  Register Process
POST /logout                    Logout
```

### User Routes (Pembeli)

```
GET  /dashboard                 User Dashboard
GET  /cart                      Shopping Cart
POST /cart/add/{bookId}         Add to Cart
PUT  /cart/{cartItemId}         Update Cart Item
DELETE /cart/{cartItemId}       Remove from Cart
GET  /cart/count                Get Cart Count (AJAX)
```

### Seller Routes (Penjual)

```
GET  /seller/dashboard          Seller Dashboard
GET  /seller/books              List Buku
GET  /seller/books/create       Form Create Buku
POST /seller/books              Store Buku
GET  /seller/books/{id}/edit    Edit Buku
PUT  /seller/books/{id}         Update Buku
DELETE /seller/books/{id}       Delete Buku
GET  /seller/orders             Order List
```

### Admin Routes

```
GET  /admin/                    Admin Dashboard
GET  /admin/dashboard           Admin Dashboard (alt)
GET  /admin/books               Manage Books
GET  /admin/users               Manage Users
GET  /admin/orders              Manage Orders/Transactions
```

---

## 🎭 User Model - Role Methods

Di `app/Models/User.php`, tersedia method untuk cek role:

```php
auth()->user()->isAdmin()        // Cek apakah admin
auth()->user()->isSeller()       // Cek apakah seller/penjual
auth()->user()->isRegularUser()  // Cek apakah pembeli

// Atau
$user->isAdmin()
$user->isSeller()
$user->isRegularUser()
```

---

## 🎨 Sidebar Components

### sidebar-user.blade.php

- Warna Biru
- Link ke dashboard, katalog, keranjang, pesanan, profil
- Cart badge untuk menampilkan jumlah item di keranjang

### sidebar-seller.blade.php

- Warna Kuning
- Link ke seller dashboard, manajemen buku, pesanan, laporan, profil
- Menunjukkan status "👑 Penjual"

### sidebar-admin.blade.php

- Warna Merah
- Link ke admin dashboard, manajemen user/seller/buku/transaksi, laporan, setting
- Menunjukkan status "👑 Administrator"

Semua sidebar:

- **Fixed position** di sebelah kiri (width: 250px)
- **Sticky top** dengan user info
- **Active state** highlight untuk menu yang aktif
- **Logout button** di bawah

---

## 📱 Layout - Dashboard

File: `resources/views/layouts/dashboard.blade.php`

Struktur:

```html
<sidebar> (berdasarkan role)
<main class="ml-64">
    <topbar>
        <page-title>
    </topbar>
    <flash-messages>
    <content>
        @yield('content')
    </content>
    <footer>
</main>
```

**Features:**

- Sidebar fixed di kiri (width: 250px)
- Main content margin-left: 250px
- Top bar sticky dengan page title
- Flash messages untuk success/error
- Footer di setiap halaman

---

## 🔄 Authentication Flow

### Registration

```
1. User klik Register
2. Isi form (name, email, password)
3. System buat user dengan role='user' (default)
4. Auto login ke user
5. Redirect ke route('dashboard')
```

### Login

```
1. User masukkan email & password
2. System cek credentials
3. Jika benar:
   - Jika role = admin → redirect /admin
   - Jika role = seller → redirect /seller/dashboard
   - Jika role = user → redirect /dashboard
4. Jika salah → back dengan error
```

---

## 🛡️ Protection & Authorization

### Route Protection

Semua dashboard routes dilindungi dengan middleware:

- `auth` - Memastikan user login
- `role:user|role:seller|role:admin` - Memastikan role sesuai

### Automatic Redirects

- Jika belum login → redirect ke `/login`
- Jika tidak sesuai role → redirect ke `/` dengan error message

### Blade Authorization

```blade
@if(auth()->user()->isAdmin())
    <!-- Show admin only content -->
@elseif(auth()->user()->isSeller())
    <!-- Show seller only content -->
@elseif(auth()->user()->isRegularUser())
    <!-- Show user only content -->
@endif
```

---

## 🚀 Developer Guide

### Add New Menu Item ke Sidebar

Edit file `components/sidebar-user.blade.php` (atau seller/admin):

```blade
<li>
    <a href="{{ route('route.name') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-gray-800 transition {{ request()->routeIs('route.name') ? 'bg-blue-600 text-white' : 'text-gray-300' }}">
        <span class="text-xl mr-3">ICON</span>
        <span>Menu Label</span>
    </a>
</li>
```

### Create New Page untuk Role

1. Buat controller di `app/Http/Controllers/Seller/` (atau rolenya)
2. Buat route di `routes/web.php` dengan middleware role
3. Buat view di `resources/views/seller/` (atau rolenya)
4. Gunakan `@extends('layouts.dashboard')` di view
5. Add menu item ke sidebar

### Check User Role di Controller

```php
public function someMethod()
{
    $user = Auth::user();

    if ($user->isAdmin()) {
        // admin only logic
    } elseif ($user->isSeller()) {
        // seller only logic
    } else {
        // user logic
    }
}
```

---

## 📊 Database Migration

File: `database/migrations/2024_01_02_000009_update_role_enum_to_users_table.php`

Updated enum untuk field `role`:

```
['user', 'seller', 'admin']
```

Default value: `'user'`

---

## ✨ Future Enhancements

- [ ] Seller verification system
- [ ] Seller rating & reviews
- [ ] Admin analytics dashboard
- [ ] Role change/upgrade flow
- [ ] Permission-based access (more granular)
- [ ] Seller commission system
- [ ] Advanced reporting

---

## 🐛 Troubleshooting

### "Anda tidak memiliki akses ke halaman ini"

- User login dengan role yang tidak sesuai
- Cek user role di database: `SELECT id, email, role FROM users WHERE email='...';`
- Update role jika perlu: `UPDATE users SET role='seller' WHERE email='...';`

### Sidebar tidak muncul

- Pastikan user login (middleware `auth`)
- Pastikan layout yang benar: `@extends('layouts.dashboard')`
- Cek role di database

### Login redirect ke landing page

- Update AuthController di method `authenticate()`
- Pastikan route name sesuai: `admin.dashboard`, `seller.dashboard`, `dashboard`

---

## 📞 Support

Jika ada pertanyaan tentang sistem role atau sidebar, cek:

1. `routes/web.php` - Route configuration
2. `app/Http/Middleware/CheckRole.php` - Role validation
3. `app/Models/User.php` - Role methods
4. `resources/views/layouts/dashboard.blade.php` - Layout
5. `resources/views/components/sidebar-*.blade.php` - Sidebar components

---

**Last Updated**: 5 April 2026
**Version**: 2.0 - Role & Sidebar System
**Status**: ✅ PRODUCTION READY
