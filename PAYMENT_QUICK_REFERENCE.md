# 🚀 PAYMENT SYSTEM - QUICK REFERENCE

**Use this as your daily command reference while testing payment system.**

---

## 📍 COMMANDS QUICK COPY/PASTE

### START DEVELOPMENT

```bash
# Terminal 1: Start Laravel
php artisan serve

# Terminal 2: Start Vite (CSS/JS compilation)
npm run dev
```

### DATABASE SETUP (Run Once)

```bash
# 1. Create database
mysql -u root
CREATE DATABASE bukupedia;
exit

# 2. Run all migrations
php artisan migrate

# 3. Create storage link for file uploads
php artisan storage:link

# 4. Verify
php artisan migrate:status  # All should show "yes"
```

### CLEAR CACHES (When Something Breaks)

```bash
php artisan optimize:clear
# OR
php artisan cache:clear && php artisan config:clear && php artisan route:clear
```

### DATABASE DEBUGGING

```bash
# Open Tinker (interactive shell)
php artisan tinker

# Then run these commands inside:
User::first()
Order::first()
Payment::first()
Order::first()->payment
Order::first()->orderItems
Schema::getColumnListing('orders')
exit()  # Exit tinker
```

### FILE UPLOAD DEBUGGING

```bash
# 1. Check if payment files directory exists
ls -la storage/app/public/payments/

# 2. Create if missing
mkdir -p storage/app/public/payments/

# 3. Fix permissions
chmod -R 755 storage/
chmod -R 755 bootstrap/cache/

# 4. Recreate symlink
php artisan storage:link --force

# 5. Verify symlink works
ls -la public/storage/
```

### ROUTES DEBUGGING

```bash
# List all payment routes
php artisan route:list | grep payment

# List all checkout routes
php artisan route:list | grep checkout

# List all dashboard routes
php artisan route:list | grep dashboard

# Check specific route
php artisan route:list | grep "orders"
```

### MIGRATION DEBUGGING

```bash
# Check status
php artisan migrate:status

# Rollback last batch
php artisan migrate:rollback

# Rollback all (WARNING: Deletes data!)
php artisan migrate:reset

# Fresh start (WARNING: Deletes data!)
php artisan migrate:refresh

# Run specific migration
php artisan migrate --path=database/migrations/2024_01_03_000099_update_payments_table.php
```

### LOG DEBUGGING

```bash
# Watch logs in real-time
tail -f storage/logs/laravel.log

# View last 100 lines
tail -100 storage/logs/laravel.log

# Search for errors
grep -i "error" storage/logs/laravel.log

# Search for specific term
grep -i "payment" storage/logs/laravel.log
```

### TEST CHECKOUT FLOW

```bash
# 1. Visit http://localhost:8000/login
# 2. Login with any user
# 3. Visit http://localhost:8000/katalog
# 4. Click a book, add to cart
# 5. Visit http://localhost:8000/cart
# 6. Click Checkout
# 7. Fill form and submit
# 8. Should redirect to payment page
```

### TEST PAYMENT - TRANSFER BANK

```bash
# 1. From payment page, select "Transfer Bank"
# 2. You should see bank details section
# 3. Try to upload a file (JPG/PNG/PDF)
# 4. Submit form
# Expected: Success, redirect to confirmation page
```

### TEST PAYMENT - COD

```bash
# 1. From payment page, select "Bayar Saat Tiba (COD)"
# 2. Upload field should disappear (hidden)
# 3. Submit form without uploading file
# Expected: Success, redirect to confirmation page
```

### VERIFY DATABASE AFTER PAYMENT

```bash
# 1. Open MySQL
mysql -u root bukupedia

# 2. Check order status
SELECT id, order_number, payment_status, status FROM orders LIMIT 5;

# 3. Check payment record
SELECT id, order_id, method, status, proof_path FROM payments;

# 4. Check if file uploaded
SELECT * FROM payments WHERE proof_path IS NOT NULL;

# 5. Exit
exit
```

### VERIFY FILE UPLOADS

```bash
# Check files exist
ls -la storage/app/public/payments/

# Check specific file
file storage/app/public/payments/payment_*.jpg

# Check file size
du -sh storage/app/public/payments/

# List all uploads
find storage/app/public/payments -type f
```

---

## 🔗 IMPORTANT URLS

```
http://localhost:8000/login            → Login page
http://localhost:8000/register         → Register page
http://localhost:8000/katalog          → Browse books
http://localhost:8000/cart             → Shopping cart
http://localhost:8000/checkout         → Checkout form
http://localhost:8000/orders/{id}/payment    → Payment page
http://localhost:8000/orders/{id}/payment/confirmation → Success page
http://localhost:8000/orders           → Orders list
http://localhost:8000/orders/{id}      → Order detail
```

---

## 📁 KEY FILES LOCATION

```
Database Setup:
  database/migrations/2024_01_03_000098_complete_orders_table.php
  database/migrations/2024_01_03_000099_update_payments_table.php

Models:
  app/Models/Order.php
  app/Models/Payment.php
  app/Models/OrderItem.php

Controllers:
  app/Http/Controllers/PaymentController.php
  app/Http/Controllers/CheckoutController.php
  app/Http/Controllers/DashboardController.php

Routes:
  routes/web.php

Views:
  resources/views/user/payment/index.blade.php
  resources/views/user/payment/confirmation.blade.php
  resources/views/pages/orders/index.blade.php
  resources/views/user/orders/show.blade.php

Helpers:
  app/Helpers/CurrencyHelper.php

Config:
  .env (database & filesystem settings)
```

---

## 🎨 TAILWIND CLASSES USED

```
Colors:
  gradient-to-r from-indigo-600 to-indigo-700  → Primary blue gradient
  gradient-to-r from-emerald-600 to-emerald-700 → Success green
  bg-yellow-100, text-yellow-800  → Warning/pending yellow
  bg-green-100, text-green-800    → Success/paid green
  bg-red-100, text-red-800        → Error/danger red
  bg-blue-100, text-blue-800      → Info blue

Spacing:
  p-4, p-6, p-8   → Padding
  mb-4, mb-6      → Margin bottom
  gap-4           → Gap between grid items

Sizing:
  w-full          → 100% width
  max-w-5xl       → Maximum width
  min-h-screen    → Full height

Rounded:
  rounded-lg      → Small radius (8px)
  rounded-2xl     → Large radius (16px)

Shadows:
  shadow-md       → Medium shadow
  shadow-lg       → Large shadow

Responsive:
  grid-cols-1 lg:grid-cols-2  → 1 col mobile, 2 col desktop
  hidden lg:block             → Hide on mobile, show on desktop
```

---

## 💾 DATABASE FIELDS

### ORDERS Table

```
id, user_id, order_number, total_amount, subtotal, status,
payment_status, payment_method, recipient_name, phone, address,
city, province, postal_code, notes, processing_date, shipped_date,
delivered_date, created_at, updated_at
```

### PAYMENTS Table

```
id, order_id, method, status, amount, transaction_id,
proof_path, verified_at, verified_by, notes, created_at, updated_at
```

### VALID STATUSES

```
payment_status:
  - unpaid
  - pending_verification  (waiting admin approval)
  - pending_delivery      (COD, waiting shipment)
  - paid

order_status:
  - pending
  - processing
  - shipped
  - delivered
  - cancelled
  - pending_verification  (waiting payment approval)
  - pending_delivery      (ready to ship)
```

---

## 🔐 VALIDATION RULES

```php
// Checkout Form
'recipient_name' => 'required|string|max:255'
'phone' => 'required|string|max:20'
'address' => 'required|string|max:500'
'city' => 'required|string|max:100'
'province' => 'required|string|max:100'
'postal_code' => 'required|string|max:10'

// Payment Form
'payment_method' => 'required|in:bank_transfer,cod'
'payment_proof' => 'required_if:payment_method,bank_transfer|file|mimes:jpg,jpeg,png,pdf|max:5120'
```

---

## 🧮 RUPIAH FORMATTING

```php
// These all work (choose one):
{{ rupiah($price) }}                    // Using helper
{{ number_format($price, 0, ',', '.') }}  // Using PHP
{{ formatPrice($price) }}               // Alternative helper

// Result:
100000  →  Rp 100.000
1500000 →  Rp 1.500.000
```

---

## 🎁 JAVASCRIPT SNIPPETS

```javascript
// Toggle payment method upload form
function toggleUploadForm() {
    const method = document.querySelector(
        'input[name="payment_method"]:checked',
    ).value;
    const uploadForm = document.getElementById("uploadProof");
    if (method === "bank_transfer") {
        uploadForm.classList.remove("hidden");
        document.getElementById("paymentProof").required = true;
    } else {
        uploadForm.classList.add("hidden");
        document.getElementById("paymentProof").required = false;
    }
}

// Copy bank number to clipboard
async function copyToClipboard(text) {
    try {
        await navigator.clipboard.writeText(text);
        Swal.fire("Copy!", "Nomor rekening tersalin", "success");
    } catch (err) {
        Swal.fire("Error", "Tidak bisa copy", "error");
    }
}

// Show success alert
Swal.fire("Sukses!", "Pembayaran diterima", "success");

// Show error alert
Swal.fire("Error", "Terjadi kesalahan", "error");
```

---

## 📊 TESTING DATA

```sql
-- Insert test user
INSERT INTO users (name, email, password, role)
VALUES ('Test User', 'test@example.com', 'hashed_password', 'user');

-- Insert test book
INSERT INTO books (title, author, isbn, price, stock)
VALUES ('Test Book', 'Test Author', '123456789', 50000, 10);

-- Insert test order
INSERT INTO orders (user_id, order_number, total_amount, subtotal, status, payment_status)
VALUES (1, 'ORD-20260407-1234', 50000, 45000, 'pending', 'unpaid');

-- Insert test payment
INSERT INTO payments (order_id, method, status, amount)
VALUES (1, 'bank_transfer', 'pending', 50000);
```

---

## 🔍 COMMON ERRORS & QUICK FIX

| Error                            | Quick Fix                                      |
| -------------------------------- | ---------------------------------------------- |
| `Undefined property order_id`    | Check Order model has `payment()` relationship |
| `SQLSTATE[HY000]: General error` | Run `php artisan migrate`                      |
| `POST /orders/*/payment 404`     | Check routes/web.php has payment routes        |
| `File upload failed`             | Run `php artisan storage:link`                 |
| `Rupiah shows as number`         | Use `{{ rupiah($price) }}`                     |
| `CSS not loading`                | Run `npm run dev`                              |
| `SweetAlert not showing`         | Check CDN link in layout                       |

---

## 🔄 FILE UPLOAD FLOW

```
User selects file
    ↓
Browser validates MIME type (client-side)
    ↓
File sent to server via PUT /orders/{id}/payment
    ↓
Server validates: file type, size (max 5MB)
    ↓
File stored to: storage/app/public/payments/payment_{orderId}_{timestamp}.ext
    ↓
File path saved to payments table: proof_path column
    ↓
Order status updated to: pending_verification (transfer) or pending_delivery (COD)
    ↓
SweetAlert shows success
    ↓
Redirect to payment confirmation page
```

---

## ⚡ PERFORMANCE TIPS

```bash
# Clear configs for faster load:
php artisan config:cache

# Optimize autoloader:
composer dump-autoload --optimize

# Cache routes:
php artisan route:cache

# Cache views:
php artisan view:cache

# ALL AT ONCE:
php artisan optimize
```

---

## 📋 STATUS COLOR MAP

```
pending_verification  →  🟡 Yellow (waiting admin)
pending_delivery      →  🟠 Orange (waiting shipment)
paid                  →  🟢 Green (done)
processing            →  🔵 Blue (processing)
shipped               →  🔵 Blue (shipped)
delivered             →  🟢 Green (delivered)
unpaid                →  🔴 Red (unpaid)
cancelled             →  ⚫ Gray (cancelled)
```

---

## 🎯 NEXT ACTION CHECKLIST

- [ ] Run `php artisan migrate`
- [ ] Run `php artisan storage:link`
- [ ] Start `php artisan serve`
- [ ] Start `npm run dev`
- [ ] Test login
- [ ] Test add to cart
- [ ] Test checkout
- [ ] Test payment → Transfer
- [ ] Test payment → COD
- [ ] Check files in `storage/app/public/payments/`
- [ ] Verify database with `php artisan tinker`

---

**Version:** 1.0.0 | Last Updated: 7 April 2026 | Status: ✅ READY
