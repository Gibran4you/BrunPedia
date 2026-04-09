# 🔐 Panduan Authentication - Brun Pedia

Sistem autentikasi Brun Pedia sudah siap! Berikut penjelasan cara kerjanya dan bagaimana menggunakannya.

---

## 📋 **Fitur Autentikasi yang Tersedia**

✅ **Register** - Membuat akun baru
✅ **Login** - Masuk ke akun
✅ **Logout** - Keluar dari akun
✅ **Validasi Input** - Pengecekan email & password
✅ **Flash Messages** - Notifikasi success/error

---

## 🛣️ **Routes yang Dibuat**

| Method | Route       | Controller                  | Fungsi                  |
| ------ | ----------- | --------------------------- | ----------------------- |
| GET    | `/register` | AuthController@showRegister | Tampilkan form register |
| POST   | `/register` | AuthController@store        | Proses registrasi       |
| GET    | `/login`    | AuthController@showLogin    | Tampilkan form login    |
| POST   | `/login`    | AuthController@authenticate | Proses login            |
| POST   | `/logout`   | AuthController@logout       | Proses logout           |

---

## 🎯 **Alur Kerja Authentication**

### **1️⃣ Proses Registrasi**

```
User klik "Register"
           ↓
GET /register → Form ditampilkan
           ↓
User isi nama, email, password
           ↓
POST /register → Validasi input
           ↓
Email sudah ada? → Tolak (valid error)
           ↓
Password < 6 char? → Tolak (valid error)
           ↓
Password ≠ confirm? → Tolak (valid error)
           ↓
✅ Buat user di database
↓
🔄 Login otomatis (session tercipta)
↓
Redirect ke "/" dengan pesan sukses
```

### **2️⃣ Proses Login**

```
User klik "Login"
           ↓
GET /login → Form ditampilkan
           ↓
User isi email & password
           ↓
POST /login → Cek di database
           ↓
Email & password cocok?
           ↓
❌ Tidak → Tampilkan error
           ↓
✅ Ya → Session tercipta (Auth::attempt berhasil)
↓
Redirect ke "/" dengan pesan sukses
```

### **3️⃣ Proses Logout**

```
User klik "Logout"
           ↓
POST /logout → Destroy session
           ↓
Redirect ke "/" dengan pesan sukses
```

---

## 💻 **File yang Dibuat/Diubah**

### **1. AuthController** (`app/Http/Controllers/AuthController.php`)

**Methods:**

- `showRegister()` - Tampil form register
- `store()` - Simpan user baru + validasi
- `showLogin()` - Tampil form login
- `authenticate()` - Cek email & password
- `logout()` - Keluar & destroy session

**Validasi di store():**

```
✓ name: required, string, max 255 chars
✓ email: required, email format, unique
✓ password: required, min 6 chars, confirmed
```

**Validasi di authenticate():**

```
✓ email: required, email format
✓ password: required
```

### **2. Views**

#### **Register View** (`resources/views/auth/register.blade.php`)

- Form dengan 4 input (nama, email, password, konfirmasi password)
- Validasi error ditampilkan di bawah input
- Link ke halaman login
- Tips penggunaan

#### **Login View** (`resources/views/auth/login.blade.php`)

- Form dengan 2 input (email, password)
- Checkbox "Ingat saya"
- Link ke register & lupa password
- Demo account info (untuk testing)

### **3. Updated Files**

#### **Navbar** (`resources/views/layouts/app.blade.php`)

- Link login & register untuk user yang belum auth
- User menu dropdown untuk user yang sudah auth
- Logout button yang benar-benar berfungsi

#### **Routes** (`routes/web.php`)

- 5 route baru untuk auth

#### **Flash Messages**

- Notifikasi sukses sesudah register/login/logout
- Notifikasi error kalau ada

---

## 🚀 **Cara Menggunakan**

### **Test Registrasi Baru**

1. Buka http://127.0.0.1:8000/register
2. Isi form:
    - Nama: "Budi Santoso"
    - Email: "budi@example.com"
    - Password: "password123"
    - Konfirmasi: "password123"
3. Klik "Daftar Sekarang"
4. Otomatis login dan redirect ke home (lihat pesan sukses ✅)

### **Test Login**

Cara 1 - Login dengan akun baru:

1. Logout dulu (klik logout di user menu)
2. Buka http://127.0.0.1:8000/login
3. Isi email & password yang baru dibuat
4. Klik "Login"

Cara 2 - Login dengan akun demo:

1. Buka http://127.0.0.1:8000/login
2. Email: `admin@bukupedia.com` atau `user@example.com`
3. Password: `password123`
4. Klik "Login"

### **Test Logout**

1. Setelah login, klik nama user di navbar
2. Dropdown menu muncul
3. Klik "Logout"
4. Redirect ke home dengan pesan sukses

---

## 🔒 **Security Best Practices**

✅ **Password Hashing** - Password di-hash dengan `Hash::make()` sebelum disimpan
✅ **CSRF Protection** - Semua form punya `@csrf` token
✅ **Session Management** - Laravel Auth built-in untuk manage session
✅ **Email Validation** - Email di-validasi format & unique
✅ **Password Confirmation** - Password harus cocok dengan konfirmasi

---

## 🧪 **Testing Checklist**

- [ ] Register dengan data valid → berhasil & auto login
- [ ] Register dengan email duplikat → error message
- [ ] Register dengan password < 6 → error message
- [ ] Register dengan password tidak cocok → error message
- [ ] Login dengan data benar → berhasil & redirect home
- [ ] Login dengan data salah → error message
- [ ] Login dengan email tidak terdaftar → error message
- [ ] Logout → redirect home dengan pesan
- [ ] Navbar menampilkan nama user setelah login
- [ ] Flash messages muncul & bisa di-close

---

## 📝 **Validasi Error Messages**

| Kondisi                | Pesan Error                       |
| ---------------------- | --------------------------------- |
| Nama kosong            | "Nama tidak boleh kosong"         |
| Email kosong           | "Email tidak boleh kosong"        |
| Email invalid          | "Format email tidak valid"        |
| Email duplikat         | "Email sudah terdaftar"           |
| Password kosong        | "Password tidak boleh kosong"     |
| Password < 6           | "Password minimal 6 karakter"     |
| Password ≠ confirm     | "Konfirmasi password tidak cocok" |
| Login email/pass salah | "Email atau password tidak cocok" |

---

## 🔗 **Integrasi dengan Fitur Lain**

### **Middleware Auth**

Untuk membuat halaman yang hanya bisa diakses user login, gunakan:

```php
Route::get('/cart', [CartController::class, 'index'])->middleware('auth');
```

Jika user tidak login, akan redirect ke login page.

### **Check User di View**

```blade
@auth
    <!-- Tampilankan kalau sudah login -->
    <p>Halo, {{ auth()->user()->name }}!</p>
@endauth

@guest
    <!-- Tampilankan kalau belum login -->
    <p>Silakan <a href="/login">login</a> dulu</p>
@endguest
```

### **Check User di Controller**

```php
if (auth()->check()) {
    // User sudah login
    $user = auth()->user();
    $name = $user->name;
    $role = $user->role; // 'user' atau 'admin'
}
```

---

## ⏭️ **Langkah Berikutnya**

1. **Shopping Cart** - Simpan keranjang di database
2. **Checkout** - Proses pembelian dengan Order model
3. **Order History** - Tampilkan riwayat belanja user
4. **Admin Panel** - CRUD buku & manage orders

---

## 💡 **Tips**

- **Password lupa?** - Nanti bisa tambah fitur "Reset Password" dengan email
- **Social Login?** - Bisa pakai Laravel Socialite untuk Facebook/Google login
- **Email verification?** - Bisa enable email verification saat register
- **Rate limiting?** - Bisa add rate limiting untuk prevent brute force

---

Autentikasi sudah ready to use! 🎉 Lanjut ke fitur shopping cart yuk! 🛒
