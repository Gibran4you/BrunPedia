# 💳 DOKUMENTASI SISTEM PEMBAYARAN - BUKU PEDIA

## 📋 DAFTAR ISI

1. [Gambaran Umum](#gambaran-umum)
2. [Arsitektur Sistem](#arsitektur-sistem)
3. [Alur Pembayaran End-to-End](#alur-pembayaran-end-to-end)
4. [Database Schema](#database-schema)
5. [Controllers & Logic](#controllers--logic)
6. [Routes](#routes)
7. [Views & UI](#views--ui)
8. [Testing Guide](#testing-guide)
9. [Troubleshooting](#troubleshooting)

---

## 🎯 GAMBARAN UMUM

Sistem pembayaran Buku Pedia adalah sistem e-commerce lengkap yang memungkinkan user untuk:

- ✅ Menjelajahi dan memilih buku
- ✅ Menambahkan ke keranjang
- ✅ Checkout dengan form alamat
- ✅ Pilih metode pembayaran (Transfer Bank / COD)
- ✅ Upload bukti transfer (jika transfer)
- ✅ Lacak status pesanan secara real-time

### Fitur Utama:

- 📦 Multiple order statuses (pending, processing, shipped, delivered)
- 💳 Multiple payment methods (bank transfer, COD)
- 📸 Upload bukti pembayaran dengan validasi
- ⏳ Verification status tracking
- 📱 Responsive design untuk mobile/desktop
- 🔔 SweetAlert notifications
- 💰 Format Rupiah automatic di semua halaman

---

## 🏗️ ARSITEKTUR SISTEM

```
User Browser
    ↓
Frontend (Blade Templates + Tailwind CSS)
    ↓
RouteGroup: /dashboard (Protected by auth:user)
    ├── CartController → Manage shopping cart
    ├── CheckoutController → Create order
    ├── PaymentController → Process payment
    ├── DashboardController → Orders list
    └── OrderController → Order detail & tracking
    ↓
Database (MySQL)
    ├── users
    ├── carts
    ├── cart_items
    ├── orders
    ├── order_items
    ├── payments
    └── shipments
```

---

## 🔄 ALUR PEMBAYARAN END-TO-END

### FLOW 1: TRANSFER BANK

```
1. USER START
   └─ Browse katalog → Add to cart → Checkout

2. CHECKOUT FORM
   └─ Isi: nama penerima, telepon, alamat
   └─ Status: order created (payment_status: 'unpaid')

3. PAYMENT PAGE
   └─ Pilih: Transfer Bank
   └─ Lihat: No. Rekening BCA
   └─ Upload: Bukti transfer
   └─ Status: 'pending_verification'

4. ADMIN VERIFICATION (Manual)
   └─ Admin lihat bukti transfer
   └─ Approve/Reject
   └─ Status: 'paid' → Diproses pengiriman
   └─ User notifikasi via email

5. PENGIRIMAN
   └─ Status: 'processing' → 'shipped' → 'delivered'
   └─ User bisa track via tracking number
```

### FLOW 2: COD (Bayar Saat Tiba)

```
1. USER START
   └─ Browse katalog → Add to cart → Checkout

2. CHECKOUT FORM
   └─ Isi: nama penerima, telepon, alamat
   └─ Status: order created (payment_status: 'unpaid')

3. PAYMENT PAGE
   └─ Pilih: COD
   └─ Tidak ada upload bukti
   └─ Status: 'pending_delivery'

4. PENGIRIMAN IMMEDIATE
   └─ Status: 'processing' → 'shipped'
   └─ Kurir tiba
   └─ User bayar kepada kurir

5. SELESAI
   └─ Status: 'delivered'
   └─ Payment marked as 'paid' (manual oleh admin)
```

---

## 💾 DATABASE SCHEMA

### USERS

```sql
- id (pk)
- name
- email
- password
- role (user|seller|admin)
```

### ORDERS

```sql
- id (pk)
- user_id (fk users)
- order_number (UNIQUE) - e.g., "ORD-20260407123456-1234"
- total_amount (decimal, 12,2)
- subtotal (decimal, 12,2)
- status (pending|processing|shipped|delivered|cancelled|pending_verification|pending_delivery)
- payment_status (unpaid|pending_verification|pending_delivery|paid)
- payment_method (bank_transfer|cod|ewallet)
- recipient_name
- phone
- address
- city
- province
- postal_code
- notes (nullable)
- processing_date (timestamp, nullable)
- shipped_date (timestamp, nullable)
- delivered_date (timestamp, nullable)
- created_at
- updated_at
```

### ORDER_ITEMS

```sql
- id (pk)
- order_id (fk orders)
- book_id (fk books)
- quantity (int)
- unit_price (decimal, 12,2)
- created_at
- updated_at
```

### PAYMENTS

```sql
- id (pk)
- order_id (fk orders, unique)
- method (bank_transfer|cod|credit_card|debit_card)
- status (pending|completed|processing|failed)
- amount (decimal, 12,2)
- transaction_id (string, nullable, unique)
- proof_path (string, nullable) - path to payment proof file
- verified_at (timestamp, nullable)
- verified_by (fk users, nullable) - admin yang verifikasi
- notes (text, nullable)
- created_at
- updated_at
```

---

## 🎮 CONTROLLERS & LOGIC

### 1. CheckoutController

**Tugasnya:**

- Tampilkan form checkout dengan cart items
- Validate form checkout
- Create order + order_items dengan database transaction
- Decrease stock untuk setiap item yang dibeli
- Clear cart setelah order created
- Redirect ke payment page

**Methods:**

```php
public function index()
// GET /checkout
// Tampilkan halaman checkout dengan cart items

public function processCheckout(Request $request)
// POST /checkout
// Process checkout: create order, order_items, payment record

public function confirmation($orderId)
// GET /checkout/confirmation/{orderId}
// Tampilkan halaman konfirmasi (deprecated, pindah ke payment.confirmation)
```

### 2. PaymentController

**Tugasnya:**

- Tampilkan halaman payment dengan ringkasan pesanan
- Handle upload bukti pembayaran
- Validate payment method & proof (jika transfer)
- Update order & payment status
- Generate transaction ID
- Redirect ke confirmation page

**Methods:**

```php
public function showPayment($orderId)
// GET /orders/{orderId}/payment
// Tampilkan halaman payment untuk order

public function processPayment(Request $request, $orderId)
// PUT /orders/{orderId}/payment
// Proses payment: upload proof, update status

public function confirmation($orderId)
// GET /orders/{orderId}/payment/confirmation
// Tampilkan halaman konfirmasi pembayaran
```

### 3. DashboardController

**Tugasnya:**

- Manage user dashboard
- List user orders dengan statistics
- Show order details

**Key Methods untuk Payment:**

```php
public function orders()
// GET /orders
// List user orders dengan filter status & pagination

public function orderDetail($orderId)
// GET /orders/{orderId}
// Tampilkan detail order dengan timeline tracking
```

---

## 🛣️ ROUTES

Semua routes dibawah `/dashboard` (protected by `auth:user` middleware):

```php
// CHECKOUT
GET    /checkout                           → CheckoutController@index       (checkout.index)
POST   /checkout                           → CheckoutController@processCheckout (checkout.process)
GET    /checkout/confirmation/{orderId}   → CheckoutController@confirmation (checkout.confirmation)

// PAYMENT
GET    /orders/{orderId}/payment           → PaymentController@showPayment   (payment.show)
PUT    /orders/{orderId}/payment           → PaymentController@processPayment (payment.process)
GET    /orders/{orderId}/payment/confirmation → PaymentController@confirmation (payment.confirmation)

// ORDERS
GET    /orders                             → DashboardController@orders     (orders.index)
GET    /orders/{orderId}                   → DashboardController@orderDetail (orders.show)
```

---

## 🎨 VIEWS & UI

### 1. Checkout Page

**File:** `resources/views/user/checkout/index.blade.php`

- Form input: nama, telepon, alamat, kota, provinsi, kodepos
- Metode pembayaran: Transfer Bank, COD
- Catatan opsional
- Ringkasan pesanan di sidebar (sticky)
- Progress indicator di top

### 2. Payment Page

**File:** `resources/views/user/payment/index.blade.php`

- Left: Order summary (items list) + Shipping info
- Right: Payment methods + Bank info + Upload form
- Conditional: Hide upload jika COD, show jika Transfer
- Drag & drop file upload
- Copy to clipboard untuk nomor rekening

### 3. Payment Confirmation

**File:** `resources/views/user/payment/confirmation.blade.php`

- Success message dengan animate bounce
- Order number + timestamp
- Payment method confirmation
- Next steps timeline
- Contact support info
- Action buttons (track order, continue shopping)

### 4. Orders List

**File:** `resources/views/pages/orders/index.blade.php`

- Statistics cards (total orders, total spent, active, completed)
- Table dengan columns: no pesanan, tanggal, item count, total, status, pembayaran, aksi
- Status badges dengan color-coded (pending-yellow, paid-green, etc)
- Pagination
- Empty state dengan CTA

### 5. Order Detail / Tracking

**File:** `resources/views/user/orders/show.blade.php`

- Order header dengan order number & status
- Timeline tracking (4 steps: received → processing → shipped → delivered)
- Shipping information
- Order items dengan book cover
- Payment status
- Action buttons (payment jika belum dibayar, track, download invoice)

---

## 🧩 COMPONENTS

### Status Badge Component

**File:** `resources/views/components/status-badge.blade.php`

```blade
<x-status-badge :status="$order->status" type="order" />
<x-status-badge :status="$order->payment_status" type="payment" />
```

**Status Types:**

- Order: pending, processing, shipped, delivered, cancelled, pending_verification, pending_delivery
- Payment: pending, pending_verification, paid, pending_delivery, failed

---

## 👨‍💻 MODELS

### Order Model

```php
class Order extends Model
{
    protected $fillable = [
        'user_id', 'order_number', 'total_amount', 'subtotal',
        'status', 'payment_status', 'payment_method',
        'recipient_name', 'phone', 'address', 'city', 'province', 'postal_code',
        'notes', 'processing_date', 'shipped_date', 'delivered_date'
    ];

    // Relationships
    public function user() {}
    public function orderItems() {}
    public function payment() {}
    public function shipment() {}
}
```

### Payment Model

```php
class Payment extends Model
{
    protected $fillable = [
        'order_id', 'method', 'status', 'amount',
        'proof_path', 'verified_at', 'verified_by',
        'transaction_id', 'notes'
    ];

    // Relationships
    public function order() {}
}
```

---

## 🧪 TESTING GUIDE

### 1. Test Checkout Flow

```bash
# 1. Login user
/login → login dengan email & password

# 2. Add to cart
/katalog → Click book → Qty + Add to cart

# 3. Go to checkout
/cart → Click Checkout

# 4. Fill form
- Nama penerima: "John Doe"
- Telepon: "081234567890"
- Alamat: "Jl. XX No. 123"
- Kota: "Jakarta"
- Provinsi: "DKI Jakarta"
- Kode Pos: "12345"

# 5. Submit
Click "Selesaikan Pembelian"
→ Should see order created dengan status 'unpaid'
→ Redirect ke payment page
```

### 2. Test Payment - Transfer Bank

```bash
# 1. Dari halaman payment
- Select: "Transfer Bank"
- Upload: Screenshot transfer / proof file
- Submit

# Expected:
✓ File uploaded ke storage/public/payments/
✓ Payment status changed to 'pending_verification'
✓ Order status changed to 'pending_verification'
✓ Redirect ke payment confirmation page
✓ Show message "Menunggu Verifikasi"
```

### 3. Test Payment - COD

```bash
# 1. Dari halaman payment
- Select: "Bayar Saat Tiba (COD)"
- Upload field hidden automatically
- Submit

# Expected:
✓ Payment status changed to 'pending_delivery'
✓ Order status changed to 'pending_delivery'
✓ Redirect ke payment confirmation page
✓ Show message "Menunggu Pengiriman"
✓ No upload file field visible
```

### 4. Test Order Tracking

```bash
# 1. Go to orders list
/orders
→ See all user orders dengan status badges

# 2. Click detail
/orders/{orderId}
→ See timeline tracking
→ See payment status
→ Timeline shows: received ✓, processing ✓, shipped ○, delivered ○
```

---

## 🛠️ MIGRATION & SETUP

### 1. Run Migrations

```bash
php artisan migrate

# Migrations yang akan dijalankan:
- 2024_01_02_000006_create_orders_table.php
- 2024_01_02_000015_create_payments_table.php
- 2024_01_03_000098_complete_orders_table.php (update orders)
- 2024_01_03_000099_update_payments_table.php (update payments)
```

### 2. Create Storage Link (untuk file uploads)

```bash
php artisan storage:link
# Creates: public/storage → storage/app/public

# Verify: Visit http://localhost:8000/storage/payments/
```

### 3. Seed Test Data (Optional)

```bash
php artisan tinker

# Create test user
User::create([
    'name' => 'Test User',
    'email' => 'test@example.com',
    'password' => Hash::make('password'),
    'role' => 'user'
]);

# Create test books
Book::factory(10)->create();
```

---

## 🐛 TROUBLESHOOTING

### Problem 1: Payment proof upload tidak berfungsi

**Solution:**

```bash
# 1. Check storage directory exists
ls -la storage/app/public/payments/

# 2. If not exists, create it
mkdir -p storage/app/public/payments/

# 3. Check permissions
chmod -R 755 storage/

# 4. Regenerate storage link
php artisan storage:link --force
```

### Problem 2: Order tidak masuk database

**Solution:**

```bash
# 1. Check database connection
php artisan tinker
DB::connection()->getPdo();

# 2. Check migration ran
php artisan migrate:status

# 3. If migration failed, rollback & retry
php artisan migrate:rollback
php artisan migrate
```

### Problem 3: Payment status tidak update

**Solution:**

```bash
# 1. Check validation errors
# Add dd($request->all()) di PaymentController

# 2. Check file validation
# Make sure file mimes & size okay

# 3. Check directory permissions
chmod -R 755 storage/app/public/
```

### Problem 4: Format Rupiah tidak tampil

**Solution:**

```bash
# Helper function ada di: app/Helpers/CurrencyHelper.php
# Gunakan di view:

{{ rupiah($price) }}
{{ formatPrice($price) }}
{{ number_format($price, 0, ',', '.') }}

# Ensure helper auto-loaded di config/app.php
```

---

## 📞 ENVIRONMENT VARIABLES

Add to `.env`:

```env
# Storage
FILESYSTEM_DISK=public

# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bukupedia
DB_USERNAME=root
DB_PASSWORD=

# Mail (untuk notifikasi - optional)
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password
```

---

## 📊 DATABASE QUERIES

### Get all pending payments waiting for verification

```sql
SELECT * FROM payments
WHERE status = 'pending'
AND method = 'bank_transfer'
ORDER BY created_at ASC;
```

### Get user order statistics

```sql
SELECT
  COUNT(*) as total_orders,
  SUM(total_amount) as total_spent,
  COUNT(CASE WHEN status = 'delivered' THEN 1 END) as completed,
  COUNT(CASE WHEN status IN ('pending', 'processing', 'shipped') THEN 1 END) as active
FROM orders
WHERE user_id = 1;
```

---

## 🔐 SECURITY NOTES

✅ **Implemented:**

- CSRF Protection (Form::token)
- Input Validation (Request validation)
- File Upload Validation (mimes, max size, required)
- Database Transactions (atomic operations)
- Authorization (auth:user middleware)
- Mass assignment protection (fillable)

⚠️ **TODO:**

- Email verification untuk order confirmation
- Payment gateway integration (Midtrans, Xendit)
- Admin dashboard untuk verification
- Rate limiting untuk payment attempts
- Logging untuk audit trail

---

## 📝 CHANGELOG

### v1.0 (Initial Release)

- ✅ Checkout flow
- ✅ Payment page dengan upload proof
- ✅ COD & Bank Transfer methods
- ✅ Order tracking
- ✅ Status badges
- ✅ Format Rupiah

---

**Last Updated:** 7 April 2026  
**Version:** 1.0.0  
**Author:** Buku Pedia Dev Team
