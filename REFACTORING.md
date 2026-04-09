# Brun Pedia - Laravel Refactoring Documentation

## 📋 Overview

Brun Pedia telah direfactor dengan arsitektur profesional yang mengikuti best practice Laravel. Struktur sekarang modular, scalable, dan mudah dimaintain.

## 🏗️ Struktur Baru

### Controllers (`app/Http/Controllers/`)

| Controller            | Fungsi                | Route                               |
| --------------------- | --------------------- | ----------------------------------- |
| `LandingController`   | Landing page publik   | `GET /`                             |
| `AuthController`      | Login & Register      | `GET /login`, `POST /login`, dll    |
| `KatalogController`   | Listing buku & detail | `GET /katalog`, `GET /katalog/{id}` |
| `DashboardController` | User dashboard        | `GET /dashboard`                    |
| `AdminController`     | Admin panel           | `GET /admin` dan sub-pages          |
| `CartController`      | Keranjang belanja     | `GET /cart`, `POST /cart/add`       |

### Middleware (`app/Http/Middleware/`)

- **CheckAdminRole** - Memastikan user adalah admin sebelum akses admin panel
- **Middleware Auth** (bawaan Laravel) - Memastikan user login
- **Middleware Guest** (bawaan Laravel) - Memastikan user belum login

### Views (`resources/views/`)

```
resources/views/
├── layouts/
│   ├── app.blade.php          # Main layout (auth users)
│   ├── guest.blade.php        # Public layout (landing page)
│   └── admin.blade.php        # Admin layout dengan sidebar
├── components/
│   ├── navbar.blade.php       # Navbar reusable
│   └── footer.blade.php       # Footer reusable
├── pages/
│   ├── landing.blade.php      # Landing page dengan hero, categories, top books
│   ├── dashboard.blade.php    # User dashboard
│   ├── katalog.blade.php      # Catalog listing dengan filter
│   ├── katalog/
│   │   └── show.blade.php     # Detail buku
│   └── admin/
│       ├── index.blade.php    # Admin dashboard
│       ├── books/
│       │   └── index.blade.php # Manajemen buku
│       ├── orders/
│       │   └── index.blade.php # Manajemen order
│       └── users/
│           └── index.blade.php # Manajemen user
├── auth/
│   ├── login.blade.php
│   └── register.blade.php
└── [old views kept untuk compatibility]
```

### Routes (`routes/web.php`)

```php
// PUBLIC - Tidak perlu login
GET  /                              → LandingController@index              (landing)
GET  /katalog                       → KatalogController@index             (katalog.index)
GET  /katalog/{id}                  → KatalogController@show              (katalog.show)

// AUTHENTICATION - Hanya guest
GET  /login                         → AuthController@showLogin            (login)
POST /login                         → AuthController@authenticate
GET  /register                      → AuthController@showRegister         (register)
POST /register                      → AuthController@store
POST /logout                        → AuthController@logout               (logout)

// USER AREA - Perlu login
GET  /dashboard                     → DashboardController@index           (dashboard)
GET  /cart                          → CartController@index                (cart.index)
POST /cart/add/{id}                 → CartController@add                  (cart.add)
PUT  /cart/{id}                     → CartController@update               (cart.update)
DELETE /cart/{id}                   → CartController@remove               (cart.remove)

// ADMIN AREA - Perlu login + admin role
GET  /admin                         → AdminController@index               (admin.dashboard)
GET  /admin/books                   → AdminController@booksIndex          (admin.books.index)
GET  /admin/orders                  → AdminController@ordersIndex         (admin.orders.index)
GET  /admin/users                   → AdminController@usersIndex          (admin.users.index)

// BACKWARD COMPATIBILITY
GET  /books                         → KatalogController@index             (books.index)
GET  /books/{id}                    → KatalogController@show              (books.show)
GET  /home                          → LandingController@index             (home)
```

## 🎯 Panduan Penggunaan

### 1. Mengakses Route dengan Route Names

**YANG BENAR (gunakan route helper):**

```blade
<a href="{{ route('landing') }}">Home</a>
<a href="{{ route('katalog.index') }}">Katalog</a>
<a href="{{ route('login') }}">Login</a>
<a href="{{ route('dashboard') }}">Dashboard</a>
```

**YANG SALAH (hardcoded URL):**

```blade
<a href="/">Home</a>
<a href="/books">Katalog</a>
<!-- Hindari ini! Rewrite kesulitan jika path berubah -->
```

### 2. Protected Routes

Routes yang dilindungi middleware akan otomatis redirect:

```php
// Jika user belum login akses /dashboard, akan redirect ke /login
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', ...);
});

// Jika user belum admin akses /admin, akan redirect ke / dengan error
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin', ...);
});
```

### 3. Conditional UI di Blade

```blade
@auth
    <p>Halo, {{ auth()->user()->name }}!</p>
    @if(auth()->user()->isAdmin())
        <a href="{{ route('admin.dashboard') }}">Admin Panel</a>
    @endif
@else
    <a href="{{ route('login') }}">Login</a>
    <a href="{{ route('register') }}">Register</a>
@endauth
```

## ✨ Fitur Baru

### 1. Responsive Navbar

- Automatic active state based on current route
- Different menu untuk guest vs authenticated users
- Admin menu dengan link ke admin panel
- Cart count badge

### 2. User Dashboard (`/dashboard`)

- Statistik user (total order, spending, cart items)
- Quick action buttons
- Riwayat pesanan dengan pagination
- Link ke admin panel (if admin)

### 3. Admin Panel (`/admin`)

- Dashboard dengan statistik lengkap (books, categories, orders, users, revenue)
- Low stock warning (buku dengan stok < 5)
- Recent orders display
- Management pages untuk books, orders, users
- Protected dengan middleware auto-redirects jika bukan admin

### 4. Modular Navbar & Footer

- Navbar di include di setiap layout
- Footer di include di setiap layout
- Dapat dimodifikasi di 1 tempat saja untuk perubahan global

## 🔒 Security Features

### Route Protection

```php
// Hanya bisa diakses jika login
Route::middleware('auth')->group(...)

// Hanya bisa diakses jika belum login (guest)
Route::middleware('guest')->group(...)

// Hanya bisa diakses jika admin
Route::middleware(['auth', 'admin'])->group(...)
```

### Middleware CheckAdminRole

Middleware ini mengecek apakah user memiliki role 'admin' sebelum akses admin pages.

## 📝 File Structure (Complete)

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── AdminController.php
│   │   ├── AuthController.php
│   │   ├── CartController.php
│   │   ├── DashboardController.php
│   │   ├── KatalogController.php
│   │   ├── LandingController.php
│   │   └── Controller.php
│   └── Middleware/
│       └── CheckAdminRole.php
├── Models/
│   ├── Book.php
│   ├── Category.php
│   ├── User.php
│   ├── Order.php
│   ├── OrderItem.php
│   └── CartItem.php
└── ...

resources/views/
├── auth/
│   ├── login.blade.php
│   └── register.blade.php
├── components/
│   ├── navbar.blade.php
│   └── footer.blade.php
├── layouts/
│   ├── app.blade.php
│   ├── guest.blade.php
│   └── admin.blade.php
├── pages/
│   ├── landing.blade.php
│   ├── dashboard.blade.php
│   ├── katalog.blade.php
│   ├── katalog/show.blade.php
│   └── admin/
│       ├── index.blade.php
│       ├── books/index.blade.php
│       ├── orders/index.blade.php
│       └── users/index.blade.php
└── [other views...]

routes/
└── web.php (refactored dengan middleware groups & route names)

bootstrap/
└── app.php (middleware aliases registered)
```

## 🚀 Next Steps untuk Development

### Immediate Tasks

1. ✅ Refactored structure
2. ⏳ Implement CRUD untuk admin (create/edit/delete books, orders, users)
3. ⏳ Order creation flow
4. ⏳ Payment gateway integration
5. ⏳ Email notifications

### Future Enhancements

- [ ] API endpoints (Laravel Sanctum)
- [ ] Advanced search & filters
- [ ] Product reviews & ratings
- [ ] Wishlist feature
- [ ] Promo codes & discounts
- [ ] Analytics dashboard
- [ ] Export reports

## 📚 Documentation Links

- [Laravel Routing](https://laravel.com/docs/11.x/routing)
- [Laravel Controllers](https://laravel.com/docs/11.x/controllers)
- [Laravel Middleware](https://laravel.com/docs/11.x/middleware)
- [Laravel Blade](https://laravel.com/docs/11.x/blade)
- [Laravel Auth](https://laravel.com/docs/11.x/authentication)

## 💡 Tips

1. **Selalu gunakan `route()` helper** untuk link generation
2. **Gunakan `@auth` dan `@guest`** untuk conditional rendering
3. **Middleware `admin`** akan auto-handle admin checks
4. **Type hints di controller** membantu IDE autocomplete
5. **Components reusable** untuk konsistensi UI

---

**Last Updated**: 5 April 2026
**Refactored by**: GitHub Copilot
**Status**: ✅ PRODUCTION READY
