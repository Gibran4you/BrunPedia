# ⚡ CHECKOUT QUICK START - Testing Guide

Fast reference for testing the checkout feature locally.

---

## 📌 Quick Setup

### Step 1: Database Migrations

```bash
cd c:\xampp\htdocs\Buku_Pedia
php artisan migrate
```

### Step 2: Refresh Autoload

```bash
composer dump-autoload
```

### Step 3: Seed Sample Data (Optional)

```bash
php artisan db:seed
```

---

## 🧪 Testing the Checkout Feature

### Prerequisites

- ✅ User registered & logged in (as regular user, not admin or seller)
- ✅ At least 1 book in cart
- ✅ Book has available stock (Book.stock > 0)

### Test Flow

#### 1️⃣ View Cart

```
URL: /cart
Expected: List of cart items with add/remove options
```

#### 2️⃣ Start Checkout

```
URL: /checkout
Method: GET
Expected: Form with fields:
- Customer Name
- Customer Phone
- Shipping Address
- City
- Postal Code
- Payment Method (dropdown)
- Notes (optional)
+ Order Summary (right sidebar)
```

#### 3️⃣ Fill Form & Submit

**Valid Example Data**:

```
Customer Name:     Budi Santoso
Customer Phone:    081234567890
Shipping Address:  Jl. Merdeka No. 25, Apartemen Mewah
City:              Jakarta Pusat
Postal Code:       12190
Payment Method:    bank_transfer
Notes:             Tolong dikemas rapi
```

**Via curl**:

```bash
curl -X POST http://localhost/checkout \
  -H "Content-Type: application/x-www-form-urlencoded" \
  -d "customer_name=Budi Santoso&customer_phone=081234567890&shipping_address=Jl%20Merdeka%2025&city=Jakarta&postal_code=12190&payment_method=bank_transfer"
```

#### 4️⃣ Validation Testing

**Test Case: Invalid Phone Number**

```
Input: 1234567890
Expected: Error message - "Nomor telepon harus dimulai dengan 08 atau +62"
```

**Test Case: Invalid Postal Code**

```
Input: 1234 (4 digits)
Expected: Error message - "Kode pos harus 5 digit"
```

**Test Case: Empty Cart**

```
Expected: Redirect to cart with message "Keranjang Anda kosong"
```

**Test Case: Insufficient Stock**

```
Setup: Order 100 books, but stock = 50
Expected: Error message - "Stok tidak cukup untuk produk..."
```

#### 5️⃣ Success - View Confirmation

```
URL: /orders/{orderId}
Expected:
- ✅ Order ID display
- ✅ Order status badge
- ✅ Items list with quantities
- ✅ Total price
- ✅ Shipping info
- ✅ Payment info
- ✅ Next steps
```

#### 6️⃣ Verify Database Updates

**After successful order, check**:

```sql
-- Check Order was created
SELECT * FROM orders WHERE user_id = 1 ORDER BY created_at DESC LIMIT 1;

-- Check OrderItems were created
SELECT * FROM order_items WHERE order_id = (last_order_id);

-- Check Stock was reduced
SELECT id, title, stock FROM books WHERE id IN (book_ids_from_order);

-- Check Payment record exists
SELECT * FROM payments WHERE order_id = (last_order_id);

-- Check Cart items were cleared
SELECT * FROM cart_items WHERE cart_id = (user_cart_id);
```

---

## 🔍 Debugging Tips

### Issue: "Call to undefined function rupiah()"

**Solution**:

```bash
composer dump-autoload
php artisan config:clear
```

### Issue: "Token mismatch" error

**Solution**:

- Add `@csrf` in form
- Or add `-H "X-CSRF-TOKEN: {{token}}"` in curl

### Issue: "Unauthenticated" error

**Solution**:

```php
// Make sure user is logged in
Auth::check() // Should return true
Auth::user()->role // Should be 'user'
```

### Issue: "Stock insufficient" even though stock > 0

**Solution**:

- Check cart has correct quantity
- Verify Book.stock value: `Book::find($id)->stock`
- Ensure stock hasn't been reserved elsewhere

### Issue: Cart not cleared after order

**Solution**:

- Check if exception occurred (check logs)
- Verify transaction completed: check Payment record exists
- Manual clear: `CartItem::where('cart_id', $cartId)->delete()`

---

## 📊 Test Cases Checklist

### Happy Path ✅

- [ ] Add items to cart
- [ ] Go to checkout
- [ ] Fill all fields correctly
- [ ] Submit form
- [ ] See confirmation page
- [ ] Verify order in database
- [ ] Verify stock decreased
- [ ] Verify cart cleared
- [ ] View order in /orders list

### Validation ✅

- [ ] Phone format validation fails
- [ ] Postal code length validation fails
- [ ] Empty phone field fails
- [ ] Empty address field fails
- [ ] Empty payment method fails

### Edge Cases ✅

- [ ] Empty cart → show error
- [ ] Insufficient stock → show error
- [ ] Stock exactly matches order qty → should work
- [ ] Duplicate order submission → should handle gracefully
- [ ] Logout before checkout → redirect to login

### Security ✅

- [ ] Non-admin can access checkout
- [ ] Admin cannot access checkout
- [ ] Seller cannot access checkout
- [ ] Non-authenticated user redirected to login
- [ ] CSRF token required for POST

---

## 🛠️ Manual Database Test

```bash
# Connect to database
mysql -u root -p buku_pedia

# Create test user
INSERT INTO users (name, email, password, role)
VALUES ('Test User', 'test@example.com', bcrypt('password'), 'user');

# Create test book with stock
INSERT INTO books (title, author, price, stock, category_id)
VALUES ('Test Book', 'Test Author', 50000, 100, 1);

# Add to cart
INSERT INTO cart_items (cart_id, book_id, quantity)
VALUES (1, 1, 2);

# Verify before checkout
SELECT * FROM cart_items WHERE cart_id = 1;
SELECT stock FROM books WHERE id = 1;

# After successful checkout, verify
SELECT * FROM orders WHERE user_id = 1 ORDER BY created_at DESC LIMIT 1;
SELECT * FROM order_items WHERE order_id = (last_order_id);
SELECT stock FROM books WHERE id = 1; -- Should be 98 (100 - 2)
SELECT * FROM cart_items WHERE cart_id = 1; -- Should be empty
SELECT * FROM payments WHERE order_id = (last_order_id);
```

---

## 🔄 Payment Methods to Test

All of these should be selectable:

1. **bank_transfer** - Bank Transfer
2. **credit_card** - Credit Card
3. **debit_card** - Debit Card
4. **e_wallet** - E-Wallet (OVO, GoPay, DANA, etc)

---

## 📱 Mobile Testing

Open in mobile browser:

```
http://localhost/checkout
```

Expected:

- ✅ Form stacks vertically
- ✅ Summary below form
- ✅ All fields readable
- ✅ Buttons easily clickable
- ✅ No horizontal scroll

---

## 📝 Sample Test Script (Laravel Tinker)

```php
php artisan tinker

# Get a test user
$user = User::where('role', 'user')->first();
Auth::setUser($user);

# Get user's cart
$cart = $user->cart;
$cart->items; # See cart items

# Get price total
$total = $cart->items->sum(fn($item) => $item->book->price * $item->quantity);
echo "Total: " . currency($total);

# Check order history
$user->orders; # See user's orders

# Check recent order details
$lastOrder = $user->orders->last();
$lastOrder->items; # OrderItems
$lastOrder->payments; # Payment records
$lastOrder->total_price;
```

---

## 🚨 Common Validation Messages

**In Indonesian** (for user feedback):

| Validation         | Message                                          |
| ------------------ | ------------------------------------------------ |
| Required field     | "Kolom ini wajib diisi"                          |
| Phone format       | "Nomor telepon harus dimulai dengan 08 atau +62" |
| Postal code        | "Kode pos harus 5 digit"                         |
| Address length     | "Alamat maksimal 500 karakter"                   |
| Missing cart       | "Keranjang Anda kosong"                          |
| Stock insufficient | "Stok tidak cukup untuk produk..."               |
| Payment failed     | "Pembayaran gagal. Silakan coba lagi"            |

---

## 🎯 Expected Console Logs

When checkout is successful, you should see:

```
[200] POST /checkout
Order ID: {order_id}
Total Price: Rp {price}
Payment Method: {method}
Status: Order created successfully
```

---

## 📊 Performance Benchmarks

Expected response times:

| Operation                    | Expected | Actual |
| ---------------------------- | -------- | ------ |
| GET /checkout (form display) | < 200ms  | \_\_\_ |
| POST /checkout (validation)  | < 300ms  | \_\_\_ |
| DB Transaction               | < 500ms  | \_\_\_ |
| Confirmation page load       | < 200ms  | \_\_\_ |

---

## ✅ Sign-Off Checklist

Before considering checkout feature complete:

- [ ] Database migrations run successfully
- [ ] Migrations create all 5 new tables
- [ ] Helper functions autoload correctly
- [ ] Checkout form displays
- [ ] Form validation works
- [ ] Successful orders create records
- [ ] Stock decreases after order
- [ ] Cart clears after order
- [ ] Confirmation page shows order details
- [ ] Error messages display in Indonesian
- [ ] Mobile responsive works
- [ ] Database transaction rolls back on error
- [ ] Authentication required works
- [ ] Role-based access works
- [ ] All routes accessible

---

**Happy Testing! 🚀**

For issues or questions, check CHECKOUT_GUIDE.md for detailed documentation.
