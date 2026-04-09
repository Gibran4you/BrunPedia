# 🛒 Checkout Feature Implementation Guide - Brun Pedia

Dokumentasi lengkap implementasi fitur checkout dari cart hingga order pada Brun Pedia.

---

## 📋 Table of Contents

1. [Overview](#overview)
2. [Architecture](#architecture)
3. [Flow Diagram](#flow-diagram)
4. [Controllers](#controllers)
5. [Routes](#routes)
6. [Views](#views)
7. [Models & Relationships](#models--relationships)
8. [Validation](#validation)
9. [Database Transaction](#database-transaction)
10. [Testing](#testing)
11. [Error Handling](#error-handling)

---

## 📊 Overview

Fitur checkout adalah proses konversi items di cart menjadi order yang nantinya akan diproses pembayaran dan pengiriman.

### Key Features:

- ✅ **Cart Management** - User menambah/hapus/edit item di cart
- ✅ **Checkout Form** - Input alamat dan metode pembayaran
- ✅ **Order Creation** - Buat order baru dengan database transaction
- ✅ **Stock Management** - Otomatis kurangi stok buku
- ✅ **Payment Record** - Simpan data pembayaran
- ✅ **Order Tracking** - User bisa track pesanan mereka

---

## 🏗️ Architecture

### Components:

```
Controller: CheckoutController
├── index()                    → Tampilkan checkout page
└── processCheckout()          → Proses order dengan transaction

Request: CheckoutRequest
├── Validasi input
└── Custom error messages

Models:
├── User (hasMany Orders, hasOne Cart)
├── Cart (hasMany CartItems)
├── CartItem (belongsTo Cart, Book)
├── Order (belongsTo User, hasMany OrderItems, Payments, Shipments)
├── OrderItem (belongsTo Order, Book)
├── Payment (belongsTo Order)
└── Book (hasMany CartItems, OrderItems)

Views:
├── checkout/index.blade.php           → Checkout form
└── checkout/confirmation.blade.php    → Order confirmation

Routes:
├── GET  /checkout                 → Show checkout form
├── POST /checkout                 → Process checkout
└── GET  /checkout/confirmation/{id} → Show confirmation
```

---

## 🔄 Flow Diagram

```
User di Cart
    ↓
Click "Checkout" button
    ↓
GET /checkout
    ↓
CheckoutController@index
    ├─ Ambil user's cart & items
    ├─ Hitung total harga
    └─ Render checkout form
    ↓
User input:
  - customer_name
  - customer_phone
  - shipping_address
  - city / postal_code
  - payment_method
    ↓
Submit form (POST)
    ↓
POST /checkout
    ↓
CheckoutController@processCheckout
    ├─ Validasi input (CheckoutRequest)
    ├─ DB::transaction() {
    │   ├─ Ambil cart user
    │   ├─ Validasi stok semua items
    │   ├─ Buat Order record
    │   ├─ Loop CartItems:
    │   │   ├─ Buat OrderItem
    │   │   └─ Kurangi book.stock
    │   ├─ Buat Payment record
    │   └─ Hapus CartItems
    │   }
    ├─ Jika sukses:
    │   └─ Redirect ke /orders/{id}
    └─ Jika error:
        └─ Redirect back with errors
            ↓
Order created successfully! ✅
```

---

## 🎮 Controllers

### CheckoutController

**File**: `app/Http/Controllers/CheckoutController.php`

#### Method 1: `index()`

```php
public function index()
{
    // Validasi user sudah login
    // Ambil cart user
    // Check cart tidak kosong
    // Hitung total harga
    // Return checkout view dengan cartItems, total, paymentMethods
}
```

**Returns**: View dengan data:

- `cartItems` - Items di cart dengan relasi book
- `totalPrice` - Total harga
- `paymentMethods` - Daftar metode pembayaran
- `user` - Data user yang login

#### Method 2: `processCheckout(Request $request)`

```php
public function processCheckout(Request $request)
{
    // Validasi input menggunakan CheckoutRequest
    // DB::transaction() {
    //   1. Ambil cart user
    //   2. Validasi stok
    //   3. Buat Order
    //   4. Buat OrderItems & kurangi stok
    //   5. Buat Payment
    //   6. Hapus CartItems
    // }
    // Return redirect dengan success/error
}
```

**Key Points**:

- Menggunakan `DB::transaction()` untuk data consistency
- Automatic rollback jika ada error
- Validasi stok sebelum membuat order
- Snapshot harga di order_items

---

## 🛣️ Routes

**File**: `routes/web.php`

```php
Route::middleware(['auth', 'role:user'])->group(function () {
    // Checkout
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'processCheckout'])->name('checkout.process');

    // Orders
    Route::get('/orders', [DashboardController::class, 'orders'])->name('orders.index');
    Route::get('/orders/{orderId}', [DashboardController::class, 'orderDetail'])->name('orders.show');
});
```

| Route          | Method | Name               | Purpose                      |
| -------------- | ------ | ------------------ | ---------------------------- |
| `/checkout`    | GET    | `checkout.index`   | Tampilkan checkout form      |
| `/checkout`    | POST   | `checkout.process` | Proses checkout & buat order |
| `/orders`      | GET    | `orders.index`     | List all orders user         |
| `/orders/{id}` | GET    | `orders.show`      | Detail order                 |

---

## 🎨 Views

### 1. checkout/index.blade.php

**Menampilkan**:

- Checkout form (personal info, address, payment method)
- Cart items summary
- Total price
- Action buttons (Back, Confirm)

**Form Fields**:

```
customer_name         (required)
customer_phone        (required, regex validation)
shipping_address      (required)
city                  (required)
postal_code           (required, 5 digits)
payment_method        (required, select)
notes                 (optional, textarea)
```

**Features**:

- ✅ Sticky order summary di right side
- ✅ Max height scrollable cart items
- ✅ Real-time validation display
- ✅ Clear error messages

### 2. checkout/confirmation.blade.php

**Menampilkan**:

- Success message dengan order ID
- Order status & info (pembayaran, pengiriman)
- Detail produk dalam tabel
- Payment info
- Next steps
- Action buttons

**Key Sections**:

1. Success banner dengan order ID
2. Status cards (payment, order, shipment)
3. Items table dengan harga per item & subtotal
4. Payment details
5. Next steps guide
6. Action buttons

---

## 📦 Models & Relationships

### User Model

```php
// Di User model:
public function cart()
{
    return $this->hasOne(Cart::class);
}

public function orders()
{
    return $this->hasMany(Order::class);
}
```

### Cart Model

```php
public function user()
{
    return $this->belongsTo(User::class);
}

public function items()
{
    return $this->hasMany(CartItem::class);
}
```

### CartItem Model

```php
public function cart()
{
    return $this->belongsTo(Cart::class);
}

public function book()
{
    return $this->belongsTo(Book::class);
}

public function getSubtotalAttribute()
{
    return $this->quantity * $this->book->price;
}
```

### Order Model

```php
public function user()
{
    return $this->belongsTo(User::class);
}

public function items()
{
    return $this->hasMany(OrderItem::class);
}

public function payments()
{
    return $this->hasMany(Payment::class);
}

public function shipments()
{
    return $this->hasMany(Shipment::class);
}

public function isPaid()
{
    return $this->payments()->where('status', 'completed')->exists();
}
```

### OrderItem Model

```php
public function order()
{
    return $this->belongsTo(Order::class);
}

public function book()
{
    return $this->belongsTo(Book::class);
}

public function getSubtotalAttribute()
{
    return $this->quantity * $this->price_per_item;
}
```

### Book Model

```php
public function update($attributes)
{
    // Ketika stok di-update dari checkout
    parent::update($attributes);
}

// Scope untuk cek stock
public function scopeAvailable($query)
{
    return $query->where('stock', '>', 0);
}
```

### Payment Model

```php
public function order()
{
    return $this->belongsTo(Order::class);
}

public function isCompleted()
{
    return $this->status === 'completed';
}
```

---

## ✅ Validation

**File**: `app/Http/Requests/CheckoutRequest.php`

### Rules:

| Field              | Rule                                                       | Message                          |
| ------------------ | ---------------------------------------------------------- | -------------------------------- |
| `customer_name`    | required, string, max:255                                  | Nama penerima wajib diisi        |
| `customer_phone`   | required, regex (08xxx or +62xxx), max:20                  | Format nomor telepon tidak valid |
| `shipping_address` | required, string, max:500                                  | Alamat pengiriman wajib diisi    |
| `city`             | required, string, max:100                                  | Kota wajib diisi                 |
| `postal_code`      | required, regex(^\d{5}$), max:10                           | Kode pos harus 5 digit           |
| `payment_method`   | required, in:bank_transfer,credit_card,debit_card,e_wallet | Metode pembayaran tidak valid    |
| `notes`            | nullable, string, max:500                                  | Catatan maksimal 500 karakter    |

### Usage:

```php
// Di controller, gunakan form request
public function processCheckout(Request $request)
{
    $validated = $request->validate([
        'customer_name' => 'required|string|max:255',
        'customer_phone' => 'required|string|regex:/^(\+62|0)[0-9]{9,12}$/',
        // ... dan seterusnya
    ]);

    // $validated sudah aman
}

// Atau gunakan CheckoutRequest
public function processCheckout(CheckoutRequest $request)
{
    $validated = $request->validated(); // Sudah di-validate
}
```

---

## 💾 Database Transaction

**Why Transaction?**

Transaction memastikan semua operasi database berjalan atomically (semua succeed atau semua rollback).

### Implementation:

```php
try {
    $order = DB::transaction(function () use ($user, $validated) {
        // 1. Get cart & items
        $cart = $user->cart;
        $cartItems = $cart->items()->with('book')->get();

        // 2. Validasi stok
        foreach ($cartItems as $item) {
            if ($item->book->stock < $item->quantity) {
                throw new \Exception("Stok tidak cukup");
            }
        }

        // 3. Buat order
        $order = Order::create([
            'user_id' => $user->id,
            'total_price' => $totalPrice,
            'status' => 'pending',
            // ... other fields
        ]);

        // 4. Pindahkan items & kurangi stok
        foreach ($cartItems as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'book_id' => $item->book_id,
                'quantity' => $item->quantity,
                'price_per_item' => $item->book->price,
            ]);

            $item->book->update([
                'stock' => $item->book->stock - $item->quantity,
            ]);
        }

        // 5. Buat payment record
        Payment::create([
            'order_id' => $order->id,
            'method' => $validated['payment_method'],
            'status' => 'pending',
            'amount' => $totalPrice,
        ]);

        // 6. Hapus cart items
        $cart->items()->delete();

        return $order;
    });

    return redirect()->route('orders.show', $order->id)->with('success', 'Order berhasil dibuat!');

} catch (\Exception $e) {
    // Jika error, semua changes otomatis di-rollback
    return back()->with('error', 'Gagal: ' . $e->getMessage());
}
```

### Transaction Benefits:

- ✅ **Atomicity** - All or nothing
- ✅ **Consistency** - Data tetap valid
- ✅ **Isolation** - Operasi tidak conflict
- ✅ **Durability** - Data tersimpan dengan aman

---

## 🧪 Testing

### Unit Test Template:

```php
// tests/Feature/CheckoutTest.php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Book;
use App\Models\Cart;
use App\Models\CartItem;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    public function test_checkout_page_requires_auth()
    {
        $response = $this->get('/checkout');
        $response->assertRedirect('/login');
    }

    public function test_checkout_page_with_valid_cart()
    {
        $user = User::factory()->create(['role' => 'user']);
        $book = Book::factory()->create(['stock' => 100]);

        $cart = $user->cart()->create();
        $cartItem = $cart->items()->create([
            'book_id' => $book->id,
            'quantity' => 2,
        ]);

        $response = $this->actingAs($user)->get('/checkout');
        $response->assertStatus(200);
        $response->assertSee($book->title);
        $response->assertSee('customer_name');
    }

    public function test_checkout_creates_order_successfully()
    {
        $user = User::factory()->create(['role' => 'user']);
        $book = Book::factory()->create(['stock' => 100, 'price' => 50000]);

        $cart = $user->cart()->create();
        $cartItem = $cart->items()->create([
            'book_id' => $book->id,
            'quantity' => 2,
        ]);

        $data = [
            'customer_name' => 'John Doe',
            'customer_phone' => '081234567890',
            'shipping_address' => 'Jl. Test No. 123',
            'city' => 'Jakarta',
            'postal_code' => '12345',
            'payment_method' => 'bank_transfer',
        ];

        $response = $this->actingAs($user)->post('/checkout', $data);

        // Check order created
        $this->assertDatabaseHas('orders', [
            'user_id' => $user->id,
            'total_price' => 100000, // 50000 * 2
        ]);

        // Check stock decreased
        $this->assertEquals(98, $book->fresh()->stock);

        // Check cart items cleared
        $this->assertEquals(0, $cart->items()->count());

        $response->assertRedirect();
    }

    public function test_checkout_fails_with_insufficient_stock()
    {
        $user = User::factory()->create(['role' => 'user']);
        $book = Book::factory()->create(['stock' => 1]); // Only 1 in stock

        $cart = $user->cart()->create();
        $cartItem = $cart->items()->create([
            'book_id' => $book->id,
            'quantity' => 5, // Trying to order 5
        ]);

        $data = [
            'customer_name' => 'John Doe',
            'customer_phone' => '081234567890',
            'shipping_address' => 'Jl. Test No. 123',
            'city' => 'Jakarta',
            'postal_code' => '12345',
            'payment_method' => 'bank_transfer',
        ];

        $response = $this->actingAs($user)->post('/checkout', $data);

        $response->assertRedirect();
        $response->assertSessionHasErrors();
        $this->assertEquals(1, $book->fresh()->stock); // Stock not changed
    }
}
```

### Run Tests:

```bash
php artisan test tests/Feature/CheckoutTest.php
```

---

## ⚠️ Error Handling

### 1. Empty Cart

```php
if ($cartItems->isEmpty()) {
    return redirect()->route('cart.index')
        ->with('error', 'Keranjang Anda kosong.');
}
```

### 2. Insufficient Stock

```php
foreach ($cartItems as $item) {
    if ($item->book->stock < $item->quantity) {
        throw new \Exception(
            "Stok buku '{$item->book->title}' tidak cukup. "
            . "Tersedia: {$item->book->stock}, Diminta: {$item->quantity}"
        );
    }
}
```

### 3. Validation Errors

```php
@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
```

### 4. Transaction Rollback

```php
try {
    DB::transaction(function () {
        // ... checkout logic
    });
} catch (\Exception $e) {
    // Transaction automatically rolled back
    return back()->with('error', 'Gagal: ' . $e->getMessage());
}
```

---

## 🎯 Best Practices Applied

✅ **Transaction for Data Consistency** - Prevent incomplete orders  
✅ **Stock Validation** - Before creating order  
✅ **Snapshot Pricing** - price_per_item stored in order_items  
✅ **Proper Validation** - CheckoutRequest with custom messages  
✅ **Error Handling** - Try-catch with meaningful messages  
✅ **Authorization** - Only authenticated users can checkout  
✅ **Role-Based** - Only regular users can buy  
✅ **Relational Data** - Proper foreign keys and relationships  
✅ **Clean Code** - Well-organized, readable, maintainable  
✅ **DRY Principle** - Reusable components and helpers

---

## 📚 Usage Example

### 1. User adds items to cart

```php
// Via route: POST /cart/add/{bookId}
// CartController@add adds item to user's cart
```

### 2. User clicks checkout button

```html
<a href="{{ route('checkout.index') }}" class="btn btn-primary"> Checkout </a>
```

### 3. User fills checkout form and submits

```html
<form action="{{ route('checkout.process') }}" method="POST">
    @csrf
    <input name="customer_name" required />
    <input name="customer_phone" required />
    ...
    <button type="submit">Confirm Order</button>
</form>
```

### 4. Order is created

```php
// POST /checkout
// CheckoutController@processCheckout creates order
// Redirects to order detail page
```

### 5. User sees order confirmation

```php
// GET /orders/{orderId}
// Shows order details with payment info
```

---

## 📱 API Integration (Future)

```php
// API endpoint structure (for mobile app)
POST /api/checkout
{
    "customer_name": "John Doe",
    "customer_phone": "081234567890",
    "shipping_address": "...",
    "city": "Jakarta",
    "postal_code": "12345",
    "payment_method": "bank_transfer"
}

Response:
{
    "success": true,
    "order": {
        "id": 123,
        "total_price": 100000,
        "status": "pending",
        "payment": {
            "transaction_id": "TRX-...",
            "method": "bank_transfer",
            "status": "pending"
        }
    }
}
```

---

## 🔗 Related Files

- Controller: `app/Http/Controllers/CheckoutController.php`
- Request: `app/Http/Requests/CheckoutRequest.php`
- View (Checkout): `resources/views/checkout/index.blade.php`
- View (Confirmation): `resources/views/checkout/confirmation.blade.php`
- Routes: `routes/web.php`
- Helper: `app/Helpers/CurrencyHelper.php`

---

## ✅ Checklist

- [x] CheckoutController created
- [x] CheckoutRequest validation created
- [x] Checkout form view
- [x] Confirmation view
- [x] Routes registered
- [x] Database transaction implemented
- [x] Error handling
- [x] Stock validation
- [x] Currency helpers
- [ ] Email notifications (Optional)
- [ ] SMS notifications (Optional)
- [ ] Payment gateway integration (Future)
- [ ] Shipment tracking (Future)

---

**Status**: ✅ READY FOR PRODUCTION  
**Last Updated**: April 5, 2026  
**Platform**: Brun Pedia E-Commerce
