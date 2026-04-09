# 🛒 Panduan Alur Pembelian Lengkap - Buku Pedia

## 📋 Ringkasan Alur Pembelian

```
┌─────────────────────────────────────────────────────────────────┐
│                    ALUR PEMBELIAN LENGKAP                        │
└─────────────────────────────────────────────────────────────────┘

1. 👤 USER LOGIN
   └─→ Akses halaman katalog & lihat buku

2. 📖 LIHAT DETAIL BUKU
   └─→ Klik buku untuk lihat detail lengkap

3. 🛒 TAMBAH KE KERANJANG
   ├─→ Tombol: "🛒 Tambah ke Keranjang"
   ├─→ Pilih jumlah (quantity)
   └─→ Buku masuk ke keranjang (CartItem)

4. 🛒 LIHAT KERANJANG
   ├─→ Klik "💳 Lihat Keranjang" atau menu Cart
   ├─→ Bisa ubah quantity atau hapus item
   ├─→ Lihat total harga
   └─→ Klik "Lanjut ke Checkout"

5. 📝 CHECKOUT (ISI DATA PENGIRIMAN)
   ├─→ Isi nama penerima
   ├─→ Isi nomor telepon
   ├─→ Isi alamat lengkap
   ├─→ Isi provinsi, kota, kode pos
   ├─→ Pilih metode pembayaran (Bank Transfer / COD)
   ├─→ (Opsional) Tambah catatan
   └─→ Klik "✓ Buat Order" → Order tersimpan di database

6. 💳 PEMBAYARAN
   ├─→ Pilih metode pembayaran:
   │   ├─ Bank Transfer: Wajib upload bukti transfer (JPG/PNG/PDF)
   │   └─ COD: Bayar saat barang sampai
   │
   ├─→ Upload bukti pembayaran (jika bank transfer)
   ├─→ Klik "Konfirmasi Pembayaran"
   └─→ Payment record tersimpan + Order status updated

7. ✅ KONFIRMASI & TRACKING
   ├─→ Lihat nomor pesanan
   ├─→ Lihat daftar buku yang dibeli
   ├─→ Lihat status pembayaran
   ├─→ Lihat status pengiriman (nanti)
   └─→ Bisa akses dari "Pesanan Saya"

8. 📦 PESANAN SAYA (ORDER HISTORY)
   ├─→ Lihat semua pesanan
   ├─→ Lihat status setiap pesanan
   ├─→ Klik detail untuk lihat lebih detail
   └─→ Lihat tracking pengiriman (jika sudah dikirim)

```

---

## 🔗 Routes yang Sudah Ada

### **Public Routes** (Tidak perlu login)

```
GET  /katalog              → Lihat daftar buku
GET  /katalog/{id}         → Lihat detail buku
GET  /books                → Alias dari /katalog
GET  /books/{id}           → Alias dari /katalog/{id}
```

### **Auth Routes** (Perlu login sebagai user)

```
POST      /cart/add/{bookId}              → Tambah buku ke keranjang
GET       /cart                           → Lihat keranjang
PUT       /cart/{cartItemId}              → Update quantity
DELETE    /cart/{cartItemId}              → Hapus dari keranjang
GET       /cart/count                     → AJAX: ambil jumlah item

GET       /checkout                       → Form checkout (dengan Cart items)
POST      /checkout                       → Proses checkout (buat Order)

GET       /orders/{orderId}/payment       → Form pembayaran
PUT       /orders/{orderId}/payment       → Proses pembayaran
GET       /orders/{orderId}/payment/confirmation  → Konfirmasi pembayaran

GET       /orders                         → Lihat semua pesanan (Pesanan Saya)
GET       /orders/{orderId}               → Lihat detail pesanan
```

---

## 📊 Database Tables yang Digunakan

### **1. carts** (Keranjang belanja per user)

```php
id                  → Primary key
user_id             → FK ke users (relationship)
created_at, updated_at
```

### **2. cart_items** (Item dalam keranjang)

```php
id                  → Primary key
cart_id             → FK ke carts
user_id             → FK ke users
book_id             → FK ke books
quantity            → Jumlah buku
created_at, updated_at
```

### **3. orders** (Pesanan/transaksi)

```php
id                  → Primary key
user_id             → FK ke users
order_number        → Nomor pesanan unik (ORD-20240101000000-1234)
total_amount        → Total harga
subtotal            → Subtotal harga
status              → pending | processing | shipped | delivered | cancelled
payment_status      → unpaid | paid | failed
payment_method      → bank_transfer | cod
recipient_name      → Nama penerima
phone               → Nomor telepon
address             → Alamat pengiriman
city                → Kota
province            → Provinsi
postal_code         → Kode pos
notes               → Catatan dari pembeli
processing_date     → Tanggal mulai diproses
shipped_date        → Tanggal dikirim
delivered_date      → Tanggal diterima
created_at, updated_at
```

### **4. order_items** (Item dalam order)

```php
id                  → Primary key
order_id            → FK ke orders
book_id             → FK ke books
quantity            → Jumlah buku
unit_price          → Harga satuan saat dibeli
created_at, updated_at
```

### **5. payments** (Pembayaran)

```php
id                  → Primary key
order_id            → FK ke orders
method              → bank_transfer | cod
status              → pending | completed | failed
amount              → Nominal pembayaran
proof_path          → Path bukti pembayaran (jika ada)
transaction_id      → ID transaksi (untuk tracking)
verified_at         → Waktu verifikasi oleh admin
verified_by         → Admin yang verifikasi
created_at, updated_at
```

---

## 🎮 Controllers yang Menangani Alur

### **1. CartController**

```php
index()          → GET /cart          Tampilkan keranjang
add()            → POST /cart/add/{id} Tambah ke keranjang
update()         → PUT /cart/{id}      Update quantity
remove()         → DELETE /cart/{id}   Hapus item
count()          → GET /cart/count     AJAX: jumlah item
```

### **2. CheckoutController**

```php
index()              → GET /checkout          Form checkout
processCheckout()    → POST /checkout         Buat order (transaction)
confirmation()       → GET /checkout/confirmation/{id}  Konfirmasi
```

### **3. PaymentController**

```php
showPayment()       → GET /orders/{id}/payment          Form pembayaran
processPayment()    → PUT /orders/{id}/payment          Proses pembayaran
confirmation()      → GET /orders/{id}/payment/confirmation  Konfirmasi
```

### **4. DashboardController**

```php
orders()            → GET /orders            Lihat semua pesanan
orderDetail()       → GET /orders/{id}       Lihat detail pesanan
```

---

## 📄 Blade Templates

### **Path Halaman Pembelian**

```
resources/views/
├── books/
│   ├── index.blade.php       → Daftar buku (katalog)
│   └── show.blade.php        → Detail buku + tombol beli
│
├── cart/
│   └── index.blade.php       → Keranjang belanja
│
├── checkout/
│   └── index.blade.php       → Form checkout (alamat, dll)
│
├── pages/
│   └── orders/
│       ├── index.blade.php   → Daftar pesanan (Pesanan Saya)
│       └── show.blade.php    → Detail pesanan
│
└── payment/
    ├── index.blade.php       → Form pembayaran
    └── confirmation.blade.php → Konfirmasi pembayaran
```

---

## ✅ Field yang Sudah Diperbaiki

### **Checkout Form Fields** (template checkout/index.blade.php)

```php
// Informasi Penerima
recipient_name      → Nama penerima (string)
phone               → Nomor telepon (string)

// Alamat Pengiriman
address             → Alamat lengkap (text)
province            → Provinsi (string)
city                → Kota (string)
postal_code         → Kode pos (string)

// Pembayaran
payment_method      → bank_transfer | cod
notes               → Catatan (opsional)
```

### **Payment Methods** (CheckoutController index())

```php
$paymentMethods = [
    'bank_transfer' => '💳 Bank Transfer',
    'cod'          => '🚚 Bayar di Tempat (COD)',
];
```

---

## 🚀 Cara Menggunakan Fitur Pembelian

### **Step 1: User Login**

```
1. Buka website
2. Klik "Login"
3. Masukkan email & password
4. Klik "Login"
```

### **Step 2: Lihat Buku & Detail**

```
1. Klik "Katalog" atau "Buku"
2. Scroll dan klik buku yang mau dibeli
3. Lihat detail, rating, harga, stok
```

### **Step 3: Tambah ke Keranjang**

```
1. Di halaman detail, pilih jumlah
2. Klik "🛒 Tambah ke Keranjang"
3. Bisa pilih "💳 Lihat Keranjang" atau lanjut shopping
```

### **Step 4: Checkout**

```
1. Klik "Lanjut ke Checkout" di halaman keranjang
2. Isi nama penerima & nomor telepon
3. Isi alamat pengiriman (provinsi, kota, kode pos)
4. Pilih metode pembayaran
5. Klik "✓ Buat Order"
```

### **Step 5: Pembayaran**

```
1. Masuk ke halaman pembayaran otomatis
2. Lihat ringkasan pesanan
3. Pilih metode pembayaran
4. Jika bank transfer:
   - Upload bukti transfer (JPG/PNG/PDF, max 5MB)
5. Klik "Konfirmasi Pembayaran"
```

### **Step 6: Lihat Pesanan**

```
1. Klik "Pesanan Saya" di menu
2. Lihat daftar semua pesanan
3. Klik pesanan untuk lihat detail
4. Lihat status pembayaran & pengiriman
```

---

## 📋 Validation Rules

### **Checkout Validation** (CheckoutController::processCheckout)

```php
recipient_name  → required, string, max:255
phone           → required, string, max:20
address         → required, string, max:500
city            → required, string, max:100
province        → required, string, max:100
postal_code     → required, string, max:10
payment_method  → required, in:bank_transfer,cod
notes           → nullable, string, max:500
```

### **Payment Validation** (PaymentController::processPayment)

```php
payment_method  → required, in:bank_transfer,cod
payment_proof   → required (if bank_transfer)
                  file, mimes:jpg,jpeg,png,pdf
                  max:5120 (5MB)
```

---

## 💾 Database Transaction Logic

### **Checkout Process** (AtomicTransaction)

```php
1. Ambil cart user
2. Validasi stok semua item
3. Buat Order record
4. Buat OrderItem records (copy dari CartItem)
5. Kurangi stok buku
6. Buat Payment record
7. Hapus CartItem records

✅ Jika semua berhasil: COMMIT
❌ Jika ada error: ROLLBACK (semua batal)
```

---

## 🐛 Common Issues & Solutions

| Issue                            | Solusi                                                             |
| -------------------------------- | ------------------------------------------------------------------ |
| "Keranjang kosong" saat checkout | Pastikan sudah tambah buku ke keranjang                            |
| "Stok tidak cukup"               | Checkout tapi stok buku berkurang di tengah jalan (race condition) |
| Payment form tidak muncul        | Pastikan order berhasil dibuat di checkout                         |
| Bukti transfer tidak terupload   | Pastikan file ≤ 5MB, format JPG/PNG/PDF                            |
| Total harga salah                | Bisa karena stok berkurang saat checkout                           |

---

## 📝 Testing Checklist

Lihat file `PURCHASE_TESTING_CHECKLIST.md` untuk checklist testing lengkap.

---

## 🔄 Alur Data

```
User naik ke halaman katalog
    ↓
User klik buku (BookController::show)
    ↓
User klik "Tambah ke Keranjang"
    ↓ (POST /cart/add/{bookId})
CartController::add()
    ├─ Cek login
    ├─ Cek stok
    ├─ Update CartItem quantity atau create baru
    └─ redirect back dengan success message
    ↓
User klik "Lanjut ke Checkout" atau menu cart
    ↓ (GET /checkout)
CheckoutController::index()
    ├─ Ambil cart user
    ├─ Ambil cart items
    ├─ Hitung total
    ├─ Return view dengan cart items & payment methods
    └─ Tampilkan checkout form
    ↓
User isi form & klik "Buat Order"
    ↓ (POST /checkout)
CheckoutController::processCheckout()
    ├─ Validasi form input
    ├─ DB Transaction START
    │   ├─ Ambil cart items
    │   ├─ Validasi stok
    │   ├─ Create Order
    │   ├─ Create OrderItems
    │   ├─ Kurangi stok buku
    │   ├─ Create Payment
    │   └─ Hapus CartItems
    ├─ DB Transaction COMMIT
    └─ redirect ke payment.show
    ↓
User masuk ke halaman pembayaran
    ↓ (GET /orders/{orderId}/payment)
PaymentController::showPayment()
    ├─ Cek ownership (order milik user yang login)
    ├─ Return view payment form
    └─ Tampilkan ringkasan order + form pembayaran
    ↓
User pilih metode & upload bukti (jika transfer)
    ↓ (PUT /orders/{orderId}/payment)
PaymentController::processPayment()
    ├─ Validasi form
    ├─ Upload file (jika ada)
    ├─ Update/Create Payment record
    ├─ Update Order payment_status
    └─ redirect ke payment.confirmation
    ↓
User lihat konfirmasi pembayaran
    └─ Bisa klik "Pesanan Saya" untuk lihat tracking
```

---

## 🎯 Fitur yang Sudah Berjalan ✅

- ✅ Tombol "Beli Sekarang" di halaman buku (bisa langsung ke cart)
- ✅ Keranjang belanja (add, update, remove)
- ✅ Checkout dengan form pengiriman
- ✅ Database transaction (atomicity)
- ✅ Pembayaran (Bank Transfer + COD)
- ✅ Upload bukti pembayaran
- ✅ Pesanan history
- ✅ Validasi stok
- ✅ Rupiah currency formatting

---

## 🔮 Fitur Masa Depan

- [ ] Shipping calculator (ongkir berdasarkan lokasi)
- [ ] Promo/coupon system
- [ ] Admin dashboard untuk verifikasi pembayaran
- [ ] Email notification
- [ ] Tracking pengiriman
- [ ] Return/refund system
- [ ] Wishlist
- [ ] Cart share (via link)

---

## 📞 Support

Jika ada error:

1. Cek terminal untuk error logs
2. Buka browser dev tools (F12)
3. Lihat Network tab untuk POST requests
4. Lihat Console tab untuk JavaScript errors
5. Cek file `storage/logs/laravel.log`
