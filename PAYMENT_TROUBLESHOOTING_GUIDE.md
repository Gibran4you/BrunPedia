# 🆘 PAYMENT SYSTEM TROUBLESHOOTING & QUICK FIX GUIDE

**Version:** 1.0.0 | **Last Updated:** 7 April 2026

---

## 🚨 EMERGENCY CHECKLIST (When Things Don't Work)

### 1. Site Doesn't Load / Error 500

```bash
# Step 1: Check error logs
tail -f storage/logs/laravel.log

# Step 2: Clear caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Step 3: Reload page
# If still error, check Step 2 below
```

### 2. Database Connection Error

```bash
# Step 1: Check .env file
cat .env | grep DB_

# Step 2: Verify credentials
# DB_HOST should be 127.0.0.1
# DB_DATABASE should be bukupedia (or your db name)
# DB_USERNAME should be root
# DB_PASSWORD should match your MySQL password

# Step 3: Test connection
php artisan tinker
DB::connection()->getPdo();
# Should not throw error

# Step 4: If error, fix .env and run:
php artisan config:cache
```

### 3. Routes Not Found / 404

```bash
# Step 1: Check if route exists
php artisan route:list | grep payment

# Step 2: If not in list:
# - Check routes/web.php exists
# - Check use PaymentController; is imported
# - Run: php artisan route:cache

# Step 3: Visit /orders/1/payment
# If 404, re-check route name in route:list
```

### 4. File Upload Not Working

```bash
# Step 1: Check storage directory
ls -la storage/app/public/

# Step 2: Create payments directory if missing
mkdir -p storage/app/public/payments

# Step 3: Check permissions
chmod -R 755 storage/
chmod -R 755 bootstrap/cache/

# Step 4: Create symlink
php artisan storage:link --force

# Step 5: Test upload
# Upload file from /orders/{id}/payment
# Check if file appears in storage/app/public/payments/
```

---

## 🔍 DETAILED TROUBLESHOOTING

### Problem 1: "SQLSTATE[HY000]: General error: 1030"

**Cause:** Database table doesn't exist or column missing  
**Solution:**

```bash
# 1. Check migrations ran
php artisan migrate:status

# 2. If not all "yes", run migrations
php artisan migrate

# 3. If you get rollback error, fix one-by-one:
php artisan migrate:refresh --seed   # WARNING: Clears all data!

# 4. Or just check what's missing:
php artisan tinker
Schema::getColumnListing('orders')
```

### Problem 2: File Upload Says "Method Not Found"

**Cause:** PaymentController method doesn't exist  
**Solution:**

```bash
# 1. Check file exists
ls app/Http/Controllers/PaymentController.php

# 2. Check method exists in file
grep "function processPayment" app/Http/Controllers/PaymentController.php

# 3. If missing, recreate file from documentation

# 4. Check route points to correct method
grep -A 1 "PUT.*payment" routes/web.php
# Should show: PaymentController@processPayment

# 5. Clear route cache
php artisan route:cache
```

### Problem 3: Form Submission Does Nothing

**Cause:** JavaScript error or form validation issue  
**Solution:**

```bash
# 1. Open browser DevTools (F12)
# 2. Go to Console tab
# 3. Look for red error messages
# 4. Check if toggleUploadForm() function exists:
javascript
console.log(typeof toggleUploadForm);

# 5. If error appears, check:
# - Is SweetAlert2 CDN loaded? (check Network tab)
# - Are script tags included? (check HTML source)

# 6. Test file upload manually
fetch('/orders/1/payment', {
    method: 'PUT',
    body: formData
}).then(r => r.text()).then(console.log)
```

### Problem 4: "Undefined Property" Error

**Cause:** Model relationship not defined  
**Solution:**

```bash
# 1. Check Order model has methods
grep "function payment" app/Models/Order.php

# 2. If missing, add to Order model:
public function payment() {
    return $this->hasOne(Payment::class);
}

# 3. Check Payment model has fillable
grep "fillable" app/Models/Payment.php

# 4. Ensure these are in fillable array:
'order_id', 'method', 'status', 'amount',
'transaction_id', 'proof_path', 'verified_at', 'verified_by'

# 5. Clear cache
php artisan cache:clear
```

### Problem 5: Upload File Shows "MIME type Validation Failed"

**Cause:** File type not allowed or file validation rule issue  
**Solution:**

```bash
# 1. Check what file types are allowed
grep "mimes:" app/Http/Controllers/PaymentController.php
# Should show: mimes:jpg,jpeg,png,pdf

# 2. Check your file type
file /path/to/your/file.jpg

# 3. If you need more types, edit PaymentController:
// Change this line:
'payment_proof' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',

// To this (if needed):
'payment_proof' => 'required|file|mimes:jpg,jpeg,png,pdf,gif,bmp|max:10240',

# 4. Test with different file type
```

### Problem 6: Payment Status Not Updating

**Cause:** Form validation failing or SQL error  
**Solution:**

```bash
# 1. Enable debugging
// In PaymentController::processPayment(), add:
dd($request->all(), $errors = $request->errors());

# 2. Check payment_method is selected
// Radio button name must be "payment_method"
// Value must be "bank_transfer" or "cod"

# 3. Check proof is uploaded if bank_transfer
// File input name must be "payment_proof"
// Required if payment_method === "bank_transfer"

# 4. Check database update
php artisan tinker
DB::table('orders')->where('id', 1)->update(['payment_status' => 'paid']);
DB::table('orders')->where('id', 1)->first();
```

### Problem 7: Rupiah Format Shows as "100000" Instead of "Rp 100.000"

**Cause:** Format function not called or helper not loaded  
**Solution:**

```bash
# 1. Check helper exists
ls app/Helpers/CurrencyHelper.php

# 2. Check it's auto-loaded in composer.json
grep "Helpers" composer.json

# 3. If not there, add to composer.json:
"autoload": {
    "psr-4": { ... },
    "files": ["app/Helpers/CurrencyHelper.php"]
}

# 4. Run composer dump and clear cache
composer dump-autoload
php artisan cache:clear

# 5. In blade file, use:
{{ rupiah($price) }}
// OR
{{ number_format($price, 0, ',', '.') }}
```

### Problem 8: "Trying to Get Property of Non-Object"

**Cause:** Order not found or relationship not loaded  
**Solution:**

```bash
# 1. Check order exists
php artisan tinker
Order::find(1)

# 2. If null, order doesn't exist. Create test order:
Order::create([
    'user_id' => 1,
    'order_number' => 'ORD-' . time(),
    'total_amount' => 100000,
    'subtotal' => 90000,
    'status' => 'pending',
    'payment_status' => 'unpaid',
    'payment_method' => 'bank_transfer'
])

# 3. Check relationship is loaded
Order::first()->payment()->first()

# 4. If error, check Payment model has order_id:
$payment = Payment::first();
$order = $payment->order;

# 5. If null, check Payment record has order_id:
Payment::first()->order_id
```

### Problem 9: CSS/Styling Not Showing

**Cause:** Tailwind CSS not compiled or changes not applied  
**Solution:**

```bash
# 1. Check if using development mode
grep "npm run dev" package.json

# 2. Start dev server:
npm run dev

# This should watch and recompile on changes

# 3. If already running, build manually:
npm run build

# 4. Check HTML has tailwind classes:
grep "rounded-2xl\|shadow-lg" resources/views/user/payment/index.blade.php

# 5. If classes are there but not showing:
# - Clear browser cache (Ctrl+Shift+Del)
# - Hard refresh page (Ctrl+F5)
# - Check browser console for CSS load errors
```

### Problem 10: "The file upload failed"

**Cause:** Storage permissions or directory missing  
**Solution:**

```bash
# 1. Check directory exists
ls -la storage/app/public/payments/

# 2. Create if missing
mkdir -p storage/app/public/payments/
chmod 755 storage/app/public/payments/

# 3. Check write permissions
touch storage/app/public/payments/test.txt
rm storage/app/public/payments/test.txt

# 4. Check PHP can write
php -r "file_put_contents('storage/app/public/payments/test.txt', 'test'); echo 'OK';"

# 5. Check .env has correct disk
grep "FILESYSTEM_DISK" .env
# Should be: FILESYSTEM_DISK=public

# 6. Verify storage link
ls -la public/storage
# Should show symlink to storage/app/public
```

### Problem 11: SweetAlert Notifications Not Showing

**Cause:** SweetAlert CDN not loaded or JavaScript error  
**Solution:**

```bash
# 1. Check CDN is loaded in layout
grep "sweetalert2" resources/views/layouts/app.blade.php

# 2. Should have:
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

# 3. If missing, add to app.blade.php before closing </body>

# 4. Check for JavaScript errors
# Open DevTools (F12) → Console tab
# Look for red errors

# 5. Test SweetAlert manually
javascript
Swal.fire("Test", "SweetAlert works!", "success");

# 6. If popup appears, SweetAlert is working
```

### Problem 12: Order Number Not Generated

**Cause:** Model observer not triggered or function missing  
**Solution:**

```bash
# 1. Check if order_number is set manually
grep "order_number" app/Models/Order.php

# 2. If using boot() or observer, check it's triggered:
// In PaymentController, add:
dd($order->order_number);

# 3. If null, generate manually:
$order = Order::find(1);
$order->update(['order_number' => 'ORD-' . time()]);

# 4. Or use in checkout controller:
'order_number' => 'ORD-' . now()->format('YmdHis') . '-' . rand(1000, 9999)
```

---

## 🔧 COMMON FIXES

### Fix #1: Clear All Caches

```bash
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan optimize:clear  # Laravel 8+
```

### Fix #2: Fix Database Connection

```bash
# 1. Edit .env
nano .env

# 2. Verify & save:
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bukupedia
DB_USERNAME=root
DB_PASSWORD=

# 3. Clear cache and reconnect
php artisan config:cache
```

### Fix #3: Reinstall Composer Dependencies

```bash
# If you suspect vendor/ is corrupted:
rm -rf vendor/
composer install

# Takes few minutes but fixes many issues
```

### Fix #4: Reset Database (WARNING: Loses Data!)

```bash
# Only if nothing else works:
php artisan migrate:reset
php artisan migrate
# Data in DB will be LOST

# Better: Backup first
mysqldump bukupedia > backup.sql
php artisan migrate:refresh
```

### Fix #5: Reset File Permissions

```bash
# Fix storage permissions
chmod -R 775 storage/
chmod -R 775 bootstrap/cache/

# On some servers, might need:
chmod -R 777 storage/
chmod -R 777 bootstrap/cache/
```

---

## ✅ VERIFICATION COMMANDS

### Verify Installation

```bash
# 1. Check Laravel version
php artisan --version

# 2. Check PHP version
php --version

# 3. Check database connection
php artisan tinker
DB::connection()->getPdo();

# 4. Check migrations
php artisan migrate:status

# 5. Check routes
php artisan route:list | grep payment

# 6. Check models load
php artisan tinker
Order::all();
Payment::all();
```

### Verify Payment System

```bash
# All in tinker:

# Check database structure
Schema::getColumnListing('orders');
Schema::getColumnListing('payments');

# Check sample records
Order::first();
Payment::first();

# Check relationships
Order::first()->payment;
Payment::first()->order;

# Check file storage
Storage::disk('public')->exists('payments/');
Storage::disk('public')->allFiles('payments');
```

---

## 📞 GETTING HELP

### Before Asking for Help, Collect:

1. Error message (full text from logs or browser)
2. Step you were on when error occurred
3. Output of: `php artisan migrate:status`
4. Output of: `php artisan route:list | grep payment`
5. Last 20 lines of: `storage/logs/laravel.log`
6. Screenshot of error (if UI issue)

### Where to Ask:

- **Logs:** `storage/logs/laravel.log`
- **Database Errors:** Check if migrations ran with `php artisan migrate:status`
- **Route Errors:** Check with `php artisan route:list`
- **Code Errors:** Check `app/Http/Controllers/PaymentController.php`

---

## 🧠 LOGIC FLOW DEBUGGING

### Payment Should Flow Like This:

```
User selects payment method
        ↓
Form validates (method required, proof required if bank_transfer)
        ↓
File uploaded to storage/public/payments/
        ↓
Payment record created in database
        ↓
Order status updated to 'pending_verification' (bank) or 'pending_delivery' (cod)
        ↓
Redirect to payment.confirmation
        ↓
Show success message
```

If one step is wrong, find which:

```bash
# 1. Is form submitting?
# Check DevTools Network tab → Does request send?

# 2. Is file uploading?
# ls storage/app/public/payments/
# File should appear here

# 3. Is database updating?
# php artisan tinker
# Payment::latest()->first();
# Order::latest()->first();

# 4. Is redirect working?
# Check response headers in Network tab
# Should see 302 Redirect
```

---

## 📋 CHECKLIST FOR BEFORE REPORTING BUG

- [ ] Error logs checked: `tail -f storage/logs/laravel.log`
- [ ] Caches cleared: `php artisan optimize:clear`
- [ ] Route exists: `php artisan route:list | grep payment`
- [ ] Database migrated: `php artisan migrate:status` (all YES)
- [ ] Storage writable: `chmod 755 storage/`
- [ ] File verified: `ls storage/app/public/payments/`
- [ ] Model loaded: `php artisan tinker` → `Order::first()`
- [ ] Relationship checked: `Order::first()->payment`

---

## 🎯 QUICK REFERENCE

| Issue               | Command                                 | Expected Result                      |
| ------------------- | --------------------------------------- | ------------------------------------ |
| Routes not showing  | `php artisan route:cache`               | Routes list includes payment routes  |
| Database error      | `php artisan migrate:status`            | All migrations show "yes"            |
| File upload fails   | `mkdir -p storage/app/public/payments/` | Directory created                    |
| CSS not working     | `npm run dev`                           | Tailwind compiles, styles appear     |
| Order not found     | `Order::first()`                        | Returns order object, not null       |
| Payment not created | `Payment::first()`                      | Returns payment object with order_id |
| Symlink missing     | `php artisan storage:link`              | public/storage created               |
| Permissions wrong   | `chmod -R 755 storage/`                 | Files writable                       |

---

**Version:** 1.0.0  
**Last Updated:** 7 April 2026  
**Status:** 🟢 READY FOR USE
