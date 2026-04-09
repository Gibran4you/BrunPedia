# ✅ Testing Checklist - Fitur Pembelian Buku

## 📋 Pre-Setup Verification

### Database Setup

- [ ] Database sudah di-setup dan terkoneksi
- [ ] Jalankan `php artisan migrate` (jika belum)
- [ ] Ada data buku di table `books` (minimal 3 buku dengan stok > 0)
- [ ] Table `users`, `carts`, `cart_items`, `orders`, `order_items`, `payments` sudah ada

### File Storage Setup

- [ ] Jalankan `php artisan storage:link` untuk file uploads
- [ ] Folder `storage/app/public/payments/` ada dan writable
- [ ] Laravel bisa write files ke `storage/app/public/`

### Server Setup

- [ ] `php artisan serve` berjalan (atau XAMPP Apache jalan)
- [ ] Database connected
- [ ] `npm run dev` berjalan (atau Vite compiled)

---

## 🧪 Testing Scenarios

### **SCENARIO 1: User Login**

**Setup**

```
Status: Tidak login (guest)
```

**Test Steps**

```
1. Buka homepage
   ✓ Lihat navbar (Logo, Katalog, Links)
   ✓ Tombol "Login" / "Register" terlihat

2. Klik "Katalog"
   ✓ Lihat daftar buku
   ✓ Setiap buku ada cover, judul, author, harga, stok
   ✓ Tombol "Lihat Detail" atau klik buku

3. Klik detail buku
   ✓ Lihat judul, author, deskripsi, harga, stok
   ✓ Ada tombol "Tambah ke Keranjang" (di-disable atau redirect login)
```

**Expected Result**

- [ ] Halaman katalog berjalan (GET /katalog)
- [ ] Halaman detail buku berjalan (GET /katalog/{id})
- [ ] Login page berjalan (GET /login)

---

### **SCENARIO 2: Add to Cart (Login Required)**

**Setup**

```
Status: Sudah login sebagai user
URL: /katalog/{book_id}
```

**Test Steps**

```
1. Buka halaman detail buku
   ✓ Lihat tombol "🛒 Tambah ke Keranjang"
   ✓ Ada input jumlah (quantity) dengan min=1, max=stok_buku

2. Set quantity = 1
   ✓ Tampilan jumlah berubah dengan tombol + dan -

3. Klik "🛒 Tambah ke Keranjang"
   ✓ Ada notifikasi/toast "Buku ditambahkan ke keranjang"
   ✓ Tidak ada error 500

4. (Opsional) Tambah buku sama lagi
   ✓ Notifikasi "Quantity buku diperbarui"
   ✓ Quantity berubah menjadi 2
   ✓ Stok di halaman tidak berubah (stok kurang saat checkout)

5. Tambah buku lain
   ✓ Bisa tambah buku berbeda
```

**Expected Result (HTTP)**

- [ ] POST /cart/add/{book_id} → 302 redirect back with success message
- [ ] Database: Ada 1+ record di table `cart_items`
- [ ] Database: `carts` table ada 1 record (per user)

**Expected Result (Display)**

- [ ] Navbar menampilkan badge dengan angka (jumlah item di cart)
- [ ] Klik cart badge → ke halaman /cart

---

### **SCENARIO 3: View Cart & Modify Quantity**

**Setup**

```
Status: Sudah login, ada 2+ items di cart
URL: /cart
```

**Test Steps**

```
1. Buka halaman keranjang (klik cart icon di navbar)
   ✓ Lihat daftar buku yang ada di keranjang
   ✓ Setiap item ada:
     - Judul buku
     - Author
     - Harga satuan
     - Quantity counter
     - Subtotal (quantity × harga)
   ✓ Total harga di bawah
   ✓ Tombol "Lanjut ke Checkout"

2. Ubah quantity item 1 → 3
   ✓ Tombol +/- atau input langsung
   ✓ Subtotal berubah
   ✓ Total harga berubah
   ✓ Tidak ada error

3. Hapus item 1
   ✓ Item hilang dari list
   ✓ Total harga updated
   ✓ Jumlah item di navbar badge berkurang

4. Klik "Lanjut ke Checkout"
   ✓ Redirect ke halaman checkout
   ✓ Cart items ditampilkan di sidebar summary
```

**Expected Result (HTTP)**

- [ ] GET /cart → view cart.index
- [ ] PUT /cart/{cart_item_id} → update quantity
- [ ] DELETE /cart/{cart_item_id} → item dihapus

**Database Check**

- [ ] Quantity di `cart_items` updated
- [ ] Item dihapus dari `cart_items` setelah delete

---

### **SCENARIO 4: Checkout Form (Filling Address)**

**Setup**

```
Status: Ada items di cart
URL: /checkout
```

**Test Steps**

```
1. Masuk ke halaman checkout
   ✓ Form ada 4 section:
     - Informasi Penerima (nama, telepon)
     - Alamat Pengiriman (address, province, city, postal_code)
     - Metode Pembayaran (radio buttons)
     - Catatan (optional)
   ✓ Sidebar kanan ada order summary dengan items & total

2. Isi form dengan valid data:
   - recipient_name: "Budi Santoso"
   - phone: "081234567890"
   - address: "Jl. Merdeka No. 123, Kelurahan X"
   - province: "Jawa Timur"
   - city: "Surabaya"
   - postal_code: "60123"
   - payment_method: "bank_transfer"
   - notes: "Tolong segera sampai"

3. Submit form ("✓ Buat Order")
   ✓ Form validation passed (tidak ada error)
   ✓ Tidak ada 500 error
   ✓ Redirect ke halaman pembayaran

4. (Alternative) Isi dengan invalid data:
   - Kosongkan recipient_name → submit
     ✓ Error: "Nama penerima wajib diisi"
   - Kosongkan phone → submit
     ✓ Error: "Nomor telepon wajib diisi"
```

**Expected Result (HTTP)**

- [ ] GET /checkout → view checkout form
- [ ] POST /checkout dengan data valid → 302 redirect ke payment.show

**Database Check**

- [ ] Ada 1 record baru di `orders` dengan:
    - order_number: "ORD-20240101...-XXXX" (unik)
    - status: "pending"
    - payment_status: "unpaid"
    - recipient_name, phone, address, city, province, postal_code terisi
    - payment_method: "bank_transfer" atau "cod"
    - total_amount: jumlah total harga
- [ ] Ada N records di `order_items` (sesuai jumlah items di cart):
    - order_id: order yang baru dibuat
    - book_id, quantity, unit_price terisi

- [ ] Stok buku berkurang:
    - Kalau order 2x Buku A, maka stok Buku A berkurang 2
- [ ] Ada 1 record di `payments` dengan:
    - order_id: order yang baru
    - method: "bank_transfer" atau "cod"
    - status: "pending"
    - amount: total_amount dari order

- [ ] Cart items dihapus:
    - `cart_items` untuk user kosong

---

### **SCENARIO 5: Payment Page**

**Setup**

```
Status: Order sudah dibuat, belum ada pembayaran
URL: /orders/{order_id}/payment
```

**Test Steps**

```
1. Buka halaman pembayaran
   ✓ Lihat informasi order:
     - Order number: "ORD-..."
     - Tanggal order
     - Items yang dibeli
     - Total harga
   ✓ Form pembayaran ada
   ✓ Di bawah ada metode pembayaran yang bisa dipilih

2. Pilih metode "Bank Transfer"
   ✓ Form upload bukti pembayaran muncul
   ✓ Input type="file" ada
   ✓ Bisa drag-drop atau klik untuk select file

3. Upload bukti transfer (JPG/PNG/PDF, < 5MB)
   ✓ File accepted
   ✓ Preview atau filename terlihat
   ✓ Tidak ada error

4. Klik "Konfirmasi Pembayaran"
   ✓ Form submit (POST)
   ✓ File ter-upload ke `storage/app/public/payments/`
   ✓ Redirect ke halaman konfirmasi
   ✓ Notifikasi success

5. (Alternative) Pilih COD
   ✓ Form upload disembunyikan
   ✓ Bisa langsung submit
   ✓ Tidak perlu upload bukti
```

**Expected Result (HTTP)**

- [ ] GET /orders/{order_id}/payment → view payment form
- [ ] PUT /orders/{order_id}/payment dengan file → 302 redirect

**Database Check**

- [ ] `payments` record updated:
    - proof*path: "payments/payment*{order_id}\_timestamp.jpg"
    - status: "pending" (untuk bank transfer) atau "completed" (untuk COD)
    - verified_at: null (menunggu admin verifikasi, untuk transfer)

- [ ] `orders` record updated:
    - payment_status: "pending" (untuk transfer) atau "paid" (untuk COD)
    - payment_method: yang dipilih user

**File Check**

- [ ] File ada di `storage/app/public/payments/payment_*.jpg`
- [ ] Ukuran file < 5MB

---

### **SCENARIO 6: Order Confirmation**

**Setup**

```
Status: Payment sudah diproses
URL: /orders/{order_id}/payment/confirmation
```

**Test Steps**

```
1. Lihat halaman konfirmasi pembayaran
   ✓ Ada badge "✅ Pembayaran Sudah Dikonfirmasi" (jika COD) atau
   ✓ Ada badge "⏳ Menunggu Verifikasi" (jika bank transfer)
   ✓ Detail order ditampilkan:
     - Order number
     - Items
     - Total
     - Status pembayaran
     - Metode pembayaran

2. Ada button "→ Lihat Detail Pesanan"
   ✓ Klik → redirect ke /orders/{order_id}
```

**Expected Result**

- [ ] GET /orders/{order_id}/payment/confirmation → view confirmation

---

### **SCENARIO 7: Orders List (Pesanan Saya)**

**Setup**

```
Status: Sudah ada 1-2 orders sebelumnya
URL: /orders
```

**Test Steps**

```
1. Buka halaman "Pesanan Saya"
   ✓ Lihat list semua order user
   ✓ Setiap order ada:
     - Order number
     - Tanggal ORDER
     - Total harga
     - Status (pending, processing, dll)
     - Payment status
     - Tombol "Lihat Detail"

2. Klik "Lihat Detail" pada order tertentu
   ✓ Redirect ke /orders/{order_id}
   ✓ Lihat detail lengkap:
     - Order number
     - Tanggal order
     - Items dengan jumlah & harga satuan
     - Total
     - Status pengiriman
     - Alamat pengiriman
     - Nomor tracking (jika sudah shipped)
     - Metode pembayaran
     - Status pembayaran
```

**Expected Result**

- [ ] GET /orders → view orders.index (list semua order)
- [ ] GET /orders/{order_id} → view orders.show (detail order)

---

### **SCENARIO 8: Stock Validation (Edge Case)**

**Setup**

```
Buku A: stok = 3
```

**Test Steps**

```
1. Buka detail Buku A
   ✓ Tampil: "Stok Tersedia: 3 Buku"

2. Tambah 5 quantity (lebih dari stok)
   ✓ Input max="3" (tidak bisa input > 3)
   ✓ Atau ada validasi

3. Tambah 2 ke cart
   ✓ Success, sekarang stok = 1 di DB

4. User lain tambah 3 ke cart
   ✓ Success, tapi stok kurang (race condition)

5. User 1 checkout (ambil 2)
   ✓ Stok tinggal -1 (ERROR!)

6. User 2 checkout (ambil 3)
   ✓ Error: "Stok buku tidak cukup"
   ✓ Order tidak dibuat
   ✓ Stok tidak berkurang
```

**Expected Result**

- [ ] Stok validation di CheckoutController::processCheckout
- [ ] Error message jelas dan informatif

---

### **SCENARIO 9: Error Handling**

**Test Cases**

```
1. Delete cart item saat checkout
   ✓ Cart item dihapus tapi user lanjut checkout
   ✓ Error: "Keranjang Anda kosong"

2. Set quantity ke 0 atau minus
   ✓ Browser tidak izinkan (HTML validation)
   ✓ Backend reject jika somehow masuk

3. Upload file > 5MB
   ✓ Validation error dari Blade

4. Upload bukan JPG/PNG/PDF
   ✓ Validation error: "Format file harus JPG, PNG, atau PDF"

5. Click payment.show tanpa authenticate
   ✓ Redirect ke login

6. Access order orang lain (/orders/{other_user_order_id})
   ✓ 403 Forbidden atau error message
```

---

## 🔍 Database Verification Queries

### Check Orders Created

```sql
SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC LIMIT 1;
```

### Check Order Items

```sql
SELECT oi.*, b.title, b.price FROM order_items oi
JOIN books b ON b.id = oi.book_id
WHERE oi.order_id = ?;
```

### Check Payments

```sql
SELECT * FROM payments WHERE order_id = ?;
```

### Check Files Uploaded

```
cd storage/app/public/payments/
ls -la
# Harus ada file payment_*.jpg atau payment_*.pdf
```

### Check Stock Reduced

```sql
SELECT id, title, stock FROM books WHERE id = ?;
# Stok harus berkurang setelah checkout
```

---

## 🎯 Test Summary Sheet

| Feature          | Status | Notes |
| ---------------- | ------ | ----- |
| Login            | [ ]    |       |
| View Catalog     | [ ]    |       |
| View Book Detail | [ ]    |       |
| Add to Cart      | [ ]    |       |
| View Cart        | [ ]    |       |
| Update Quantity  | [ ]    |       |
| Remove from Cart | [ ]    |       |
| Checkout Form    | [ ]    |       |
| Checkout Process | [ ]    |       |
| Payment Form     | [ ]    |       |
| File Upload      | [ ]    |       |
| Payment Process  | [ ]    |       |
| Orders List      | [ ]    |       |
| Order Detail     | [ ]    |       |
| Stock Validation | [ ]    |       |
| Error Handling   | [ ]    |       |

---

## 🐛 Debugging Tips

### Browser DevTools (F12)

```
1. Network tab → Check POST requests
2. Console tab → Check JavaScript errors
3. Storage tab → Check localStorage/cookies
```

### Laravel Logs

```bash
tail -f storage/logs/laravel.log
# Lihat error messages realtime
```

### Local Testing

```bash
# Terminal 1
php artisan serve

# Terminal 2
npm run dev

# Browser: http://localhost:8000
```

### Database Inspection

```bash
php artisan tinker

# Lihat order
Order::find(1)->with('orderItems', 'payment')->first()

# Lihat cart items
Cart::find(1)->items()->with('book')->get()

# Lihat user cart
Auth::user()->cart()->with('items.book')->first()
```

---

## 📞 Common Test Errors & Fixes

| Error                   | Cause                                       | Fix                                      |
| ----------------------- | ------------------------------------------- | ---------------------------------------- |
| 404 Not Found /checkout | CheckoutController redirect view path salah | Update path ke resources/views/checkout/ |
| "Keranjang kosong"      | User belum tambah item                      | Tambah item di catalog dulu              |
| File tidak ter-upload   | storage:link belum dijalankan               | `php artisan storage:link`               |
| 500 error saat checkout | Stok berkurang/error validasi               | Lihat laravel.log                        |
| "CSRF token mismatch"   | @csrf tidak ada di form                     | Tambah @csrf di dalam form               |
| Payment form kosong     | $paymentMethods tidak dikirim               | Check CheckoutController index()         |

---

## ✅ Final Checklist

Sebelum declare "DONE":

- [ ] Seluruh scenario di atas sudah tested
- [ ] Tidak ada 500 errors
- [ ] Database sesuai dengan kondisi yang diharapkan
- [ ] File upload bekerja
- [ ] Stock validation bekerja
- [ ] UI terlihat rapi dan user-friendly
- [ ] Semua tombol & link berfungsi
- [ ] Responsive di mobile dan desktop

---

**Status**: Ready for Testing  
**Last Updated**: 2024-01-15
**Tested By**: ******\_******
**Date Tested**: ******\_******
