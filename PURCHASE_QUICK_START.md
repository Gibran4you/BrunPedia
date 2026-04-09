# 🚀 Quick Start - Fitur Pembelian Buku

## ⚡ Setup Cepat (5 Menit)

### 1️⃣ Jalankan Migration Terbaru

```bash
cd c:\xampp\htdocs\Buku_Pedia

# Jika belum jalankan migrate
php artisan migrate

# Jika sudah migrate tapi ada update, jalankan ini
php artisan migrate --force
```

### 2️⃣ Setup File Storage

```bash
# Untuk enable file upload
php artisan storage:link

# Verifikasi: folder `storage/app/public/payments` harus ada
```

### 3️⃣ Jalankan Server

```bash
# Terminal 1 - Laravel Server
php artisan serve

# Terminal 2 - Vite (untuk frontend assets)
npm run dev

# Buka browser: http://localhost:8000
```

### 4️⃣ Buat Test User

```bash
# Option A: Via Form (Manual)
1. Buka http://localhost:8000/register
2. Isi form register dengan data test
3. Role akan auto-set ke "user"

# Option B: Via Tinker (Langsung)
php artisan tinker

>>> $user = \App\Models\User::create([
  'name' => 'Budi Test',
  'email' => 'budi@test.com',
  'password' => bcrypt('password'),
  'role' => 'user'
]);

>>> exit
```

### 5️⃣ Pastikan Ada Data Buku

```bash
# Check di database
php artisan tinker

# Lihat daftar buku
>>> \App\Models\Book::all();

# Jika kosong, jalankan seeder
>>> Artisan::call('db:seed');

# atau specific seeder
>>> Artisan::call('db:seed', ['--class' => 'BookSeeder']);
```

---

## 🎯 Alur Pembelian Singkat

```
1. Login → http://localhost:8000/login

2. Katalog → http://localhost:8000/katalog

3. Klik Buku → http://localhost:8000/katalog/{book_id}

4. Tambah ke Cart → 🛒 Tombol "Tambah ke Keranjang"

5. Lihat Cart → http://localhost:8000/cart

6. Checkout → http://localhost:8000/checkout
   - Isi nama, telepon, alamat
   - Pilih metode pembayaran

7. Pembayaran → http://localhost:8000/orders/{order_id}/payment
   - Upload bukti (jika bank transfer)
   - Klik konfirmasi

8. Pesanan → http://localhost:8000/orders
   - Lihat semua pesanan
   - Lihat detail pesanan
```

---

## 🔗 Routes Penting

| Endpoint                     | Method | Deskripsi                 |
| ---------------------------- | ------ | ------------------------- |
| `/katalog`                   | GET    | Lihat semua buku          |
| `/katalog/{id}`              | GET    | Detail buku + tombol beli |
| `/cart`                      | GET    | Lihat keranjang           |
| `/cart/add/{book_id}`        | POST   | Tambah ke keranjang       |
| `/cart/{item_id}`            | PUT    | Update quantity           |
| `/cart/{item_id}`            | DELETE | Hapus item                |
| `/checkout`                  | GET    | Form checkout             |
| `/checkout`                  | POST   | Proses checkout           |
| `/orders/{order_id}/payment` | GET    | Form pembayaran           |
| `/orders/{order_id}/payment` | PUT    | Proses pembayaran         |
| `/orders`                    | GET    | Riwayat pesanan           |
| `/orders/{order_id}`         | GET    | Detail pesanan            |

---

## 📊 Database Tables

### Yang Sudah Ada

- ✅ `users` - User data (sudah ada)
- ✅ `books` - Data buku (sudah ada)
- ✅ `categories` - Kategori buku (sudah ada)

### Yang Sudah Dibuat untuk Pembelian

- ✅ `carts` - Keranjang per user
- ✅ `cart_items` - Item dalam keranjang
- ✅ `orders` - Pesanan/transaksi
- ✅ `order_items` - Item dalam pesanan
- ✅ `payments` - Data pembayaran

### Migration yang Sudah Dijalankan

```bash
# Lihat dengan
php artisan migrate:status

# Harusnya ada migration dengan nama:
- create_carts_table
- create_cart_items_table
- create_orders_table
- create_order_items_table
- create_payments_table
```

---

## 📝 Blade Templates (Views)

### Halaman Pembelian

```
resources/views/
├── books/
│   ├── index.blade.php      → Katalog (daftar buku)
│   └── show.blade.php       → Detail buku + tombol beli
├── cart/
│   └── index.blade.php      → Keranjang belanja
├── checkout/
│   └── index.blade.php      → Form checkout
├── pages/orders/
│   ├── index.blade.php      → Riwayat pesanan (Pesanan Saya)
│   └── show.blade.php       → Detail pesanan
└── user/payment/
    ├── index.blade.php      → Form pembayaran
    └── confirmation.blade.php  → Konfirmasi pembayaran
```

---

## 🎮 Controllers (Backend Logic)

### CartController (`app/Http/Controllers/CartController.php`)

```php
public function index()               // GET /cart
public function add($bookId)          // POST /cart/add/{bookId}
public function update($cartItemId)   // PUT /cart/{cartItemId}
public function remove($cartItemId)   // DELETE /cart/{cartItemId}
public function count()               // GET /cart/count (AJAX)
```

### CheckoutController (`app/Http/Controllers/CheckoutController.php`)

```php
public function index()               // GET /checkout (form checkout)
public function processCheckout()     // POST /checkout (buat order)
public function confirmation($id)     // GET /checkout/confirmation/{id}
```

### PaymentController (`app/Http/Controllers/PaymentController.php`)

```php
public function showPayment($id)      // GET /orders/{id}/payment
public function processPayment($id)   // PUT /orders/{id}/payment
public function confirmation($id)     // GET /orders/{id}/payment/confirmation
```

### DashboardController (`app/Http/Controllers/DashboardController.php`)

```php
public function orders()              // GET /orders (riwayat pesanan)
public function orderDetail($id)      // GET /orders/{id} (detail pesanan)
```

---

## 🔍 Testing Manual

### Test 1: Tambah ke Keranjang

```
1. Login
2. Buka /katalog
3. Pilih buku → /katalog/1
4. Isi quantity = 2
5. Klik "Tambah ke Keranjang"
   ✓ Harus ada success message
   ✓ Badge di navbar harus update
```

### Test 2: Checkout

```
1. Klik cart → /cart
2. Klik "Lanjut ke Checkout"
3. Isi form:
   - recipient_name: "Budi Santoso"
   - phone: "081234567890"
   - address: "Jl. Merdeka No. 123"
   - province: "Jawa Timur"
   - city: "Surabaya"
   - postal_code: "60123"
4. Pilih payment_method = "bank_transfer"
5. Klik "Buat Order"
   ✓ Harus redirect ke payment page
   ✓ Order harus ada di database
```

### Test 3: Pembayaran

```
1. Di halaman payment
2. Pilih metode pembayaran
3. Jika bank_transfer: upload file JPG/PNG/PDF (< 5MB)
4. Klik "Konfirmasi Pembayaran"
   ✓ File harus ter-upload
   ✓ Payment status harus berubah
```

### Test 4: Lihat Pesanan

```
1. Klik "Pesanan Saya" → /orders
2. Lihat daftar semua pesanan
   ✓ Harus ada pesanan yang baru dibuat
3. Klik detail pesanan
   ✓ Lihat order items
   ✓ Lihat payment info
   ✓ Lihat shipping address
```

---

## 🐛 Troubleshooting

### Error: "Keranjang Anda kosong" di checkout

**Penyebab**: User belum tambah item ke keranjang  
**Solusi**: Tambah buku dulu di halaman katalog

### Error: 500 saat checkout

**Penyebab**: Ada masalah di processCheckout  
**Solusi**: Lihat `storage/logs/laravel.log`

```bash
tail -f storage/logs/laravel.log
```

### Error: File tidak ter-upload di payment

**Penyebab**: Storage:link belum dijalankan  
**Solusi**:

```bash
php artisan storage:link
# Verifikasi
ls -la public/storage
```

### Error: CSRF token mismatch

**Penyebab**: @csrf tidak ada di form  
**Solusi**: Pastikan form ada `@csrf` di dalam form

### Error: Database table tidak ada

**Penyebab**: Migration belum dijalankan  
**Solusi**:

```bash
php artisan migrate
```

---

## 💻 Debugging Tips

### 1. Check Database

```bash
php artisan tinker

# Lihat orders yang baru dibuat
>>> \App\Models\Order::latest()->first();

# Lihat order items
>>> \App\Models\Order::find(1)->orderItems;

# Lihat payment
>>> \App\Models\Order::find(1)->payment;

# Lihat cart items user
>>> auth()->user()->cartItems;
```

### 2. Check File Upload

```bash
# Ubuntu/Mac
ls -la storage/app/public/payments/

# Windows PowerShell
Get-ChildItem -Path storage/app/public/payments/
```

### 3. Check Logs

```bash
# Linux/Mac
tail -f storage/logs/laravel.log

# Windows PowerShell
Get-Content storage/logs/laravel.log -Tail 20
```

### 4. Browser DevTools (F12)

```
Network tab:
  - POST /checkout
  - PUT /orders/{id}/payment

Console tab:
  - JavaScript errors

Storage tab:
  - Check cookies/localStorage
```

---

## 📚 Dokumentasi Lengkap

Untuk informasi lebih detail, baca:

- **PURCHASE_FLOW_GUIDE.md** - Penjelasan alur lengkap
- **PURCHASE_TESTING_CHECKLIST.md** - Checklist testing lengkap
- **DATABASE_ARCHITECTURE.md** - Struktur database

---

## ✅ Checklist Kesiapan

Sebelum bisa gunakan fitur pembelian:

- [ ] Database sudah di-setup dan connected
- [ ] Migration sudah dijalankan (`php artisan migrate`)
- [ ] File storage sudah linked (`php artisan storage:link`)
- [ ] Ada data buku di database
- [ ] Test user sudah dibuat
- [ ] Laravel server berjalan (`php artisan serve`)
- [ ] Vite sudah compiled (`npm run dev`)
- [ ] Bisa akses http://localhost:8000
- [ ] Bisa login
- [ ] Bisa lihat katalog buku
- [ ] Bisa tambah ke keranjang
- [ ] Bisa checkout
- [ ] Bisa upload bukti pembayaran
- [ ] Bisa lihat pesanan di "Pesanan Saya"

---

## 🎯 Next Steps

1. ✅ Fitur pembelian sudah berfungsi
2. 📋 Test dengan checklist di `PURCHASE_TESTING_CHECKLIST.md`
3. 🐛 Fix bugs jika ada
4. 🚀 Deploy ke production
5. 📊 Setup admin dashboard untuk verifikasi pembayaran
6. 📧 Setup email notifications

---

## 📞 Support

Jika ada masalah:

1. Cek error di `storage/logs/laravel.log`
2. Buka browser DevTools (F12)
3. Baca dokumentasi di file-file .md
4. Check database state dengan `php artisan tinker`

---

**Status**: ✅ **READY TO USE**  
**Last Updated**: 2024-01-15  
**Version**: 1.0
