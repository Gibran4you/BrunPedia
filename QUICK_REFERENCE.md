# 🚀 Quick Reference Guide - Brun Pedia Laravel

## 📍 Main Routes

```
PUBLIC       /                          Landing Page
             /katalog                   Catalog Listing
             /katalog/{id}              Book Details

AUTH         /login                     Login
             /register                  Register

PROTECTED    /dashboard                 User Dashboard
             /cart                      Shopping Cart

ADMIN        /admin                     Admin Dashboard
             /admin/books               Manage Books
             /admin/orders              Manage Orders
             /admin/users               Manage Users
```

## 🔧 Key Files to Modify

| File                           | Purpose                 |
| ------------------------------ | ----------------------- |
| `routes/web.php`               | Add new routes here     |
| `app/Http/Controllers/*`       | Add business logic      |
| `resources/views/pages/*`      | Add/modify pages        |
| `resources/views/components/*` | Global navbar/footer    |
| `bootstrap/app.php`            | Register new middleware |

## 📝 Common Tasks

### Add New Public Route

```php
// routes/web.php
Route::get('/about', [AboutController::class, 'index'])->name('about');
```

### Add New Protected Route (require login)

```php
// routes/web.php
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
});
```

### Add New Admin Route

```php
// routes/web.php
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/reports', [AdminController::class, 'reports'])->name('admin.reports');
});
```

### Create New Controller

```bash
php artisan make:controller PageController
```

### Link in Blade (ALWAYS USE route())

```blade
<a href="{{ route('landing') }}">Home</a>
<a href="{{ route('katalog.show', $book->id) }}">View Book</a>
```

### Conditional Auth

```blade
@auth
    <p>Welcome {{ auth()->user()->name }}</p>
@else
    <a href="{{ route('login') }}">Login</a>
@endauth
```

## 🎨 Layout Usage

```blade
{{-- Public page --}}
@extends('layouts.guest')
@section('content')
    ...
@endsection

{{-- Authenticated page --}}
@extends('layouts.app')
@section('content')
    ...
@endsection

{{-- Admin page --}}
@extends('layouts.admin')
@section('page-title', 'My Admin Page')
@section('content')
    ...
@endsection
```

## ✅ Checklist for New Features

- [ ] Create controller in `app/Http/Controllers/`
- [ ] Add routes in `routes/web.php` with names
- [ ] Create blade views in `resources/views/pages/`
- [ ] Add middleware if protected
- [ ] Update navbar if main navigation
- [ ] Test in browser
- [ ] Check no red errors in Problems tab

## 🐛 Debugging

```php
// View variable in blade
{{ dd($variable) }}

// Log to storage/logs/laravel.log
\Log::info('Debug message', ['var' => $value]);

// View error pages
// 404 → resources/views/errors/404.blade.php
// 500 → resources/views/errors/500.blade.php
```

## 🔐 User Authorization

```php
// Check if user is admin
auth()->user()->isAdmin()

// Check if user is logged in
auth()->check()

// Get current user
auth()->user()

// Get user ID
auth()->id()
```

## 📦 Commonly Used Helpers

```php
// Redirect with message
redirect('/')->with('success', 'Done!');

// Get request parameter
request('search')
request()->get('category')

// Validate input
$validated = $request->validate([
    'name' => 'required|string',
    'email' => 'required|email|unique:users',
]);
```

## 🎯 Architecture Pattern

```
User Request
    ↓
Router (routes/web.php) - checks middleware
    ↓
Controller - responsible for business logic
    ↓
Model - interacts with database
    ↓
View - display to user
```

## ⚡ Performance Tips

1. Use eager loading for relationships

    ```php
    $books = Book::with('category')->paginate(12);
    ```

2. Cache frequently accessed data
3. Use indexes on database columns
4. Minimize queries with select()
    ```php
    $books = Book::select('id', 'title', 'price')->get();
    ```

## 📞 Support

For issues, check:

1. `REFACTORING.md` - Full documentation
2. `routes/web.php` - Available routes
3. `app/Http/Controllers/` - Controller methods
4. `resources/views/` - Available views
