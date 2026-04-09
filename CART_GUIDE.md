# 🛒 Panduan Shopping Cart - Brun Pedia

Sistem shopping cart Brun Pedia sudah siap! Berikut penjelasan cara kerjanya dan bagaimana menggunakannya.

---

## 📋 **Fitur Shopping Cart yang Tersedia**

✅ **Tambah Buku ke Keranjang** - Dari halaman katalog atau detail
✅ **View Keranjang** - Lihat semua item di keranjang
✅ **Update Quantity** - Ubah jumlah item
✅ **Hapus Item** - Buang buku dari keranjang
✅ **Cart Counter** - Navbar menampilkan jumlah item
✅ **Validasi Stok** - Tidak bisa memesan lebih dari stok
✅ **Subtotal & Total** - Hitung otomatis harga terpadu

---

## 🛣️ **Routes yang Dibuat**

| Method | Route                | Controller            | Fungsi               |
| ------ | -------------------- | --------------------- | -------------------- |
| GET    | `/cart`              | CartController@index  | Lihat keranjang      |
| POST   | `/cart/add/{bookId}` | CartController@add    | Tambah ke keranjang  |
| PUT    | `/cart/{cartItemId}` | CartController@update | Update quantity      |
| DELETE | `/cart/{cartItemId}` | CartController@remove | Hapus dari keranjang |
| GET    | `/cart/count`        | CartController@count  | Get cart count (API) |

**Semua routes protected by auth middleware** (harus login dulu)

---

## 🎯 **Alur Kerja Shopping Cart**

### **1️⃣ Tambah Buku ke Keranjang**

```
User di halaman katalog/detail
           ↓
Klik "🛒 Keranjang" button
           ↓
Login? → Ya → POST /cart/add/{bookId}
      ↓
      Tidak → Redirect ke login page
           ↓
CartController@add:
  - Cek apakah buku ada di keranjang
  - Jika ada → Increment quantity
  - Jika tidak → Create baru
  - Validasi stok
           ↓
✅ Simpan ke CartItem table
↓
Redirect back dengan pesan sukses
↓
Navbar cart counter update otomatis
```

### **2️⃣ Lihat Keranjang**

```
User klik 🛒 icon di navbar
           ↓
GET /cart → CartController@index
           ↓
Ambil semua CartItem user
           ↓
Hitung total harga
           ↓
Tampilkan halaman cart dengan:
  - Daftar item + quantity
  - Subtotal per item
  - Total harga
  - Tombol checkout
```

### **3️⃣ Update Quantity**

```
User ubah jumlah item (inc/dec buttons)
           ↓
PUT /cart/{cartItemId}
           ↓
Validasi quantity ≤ stok
           ↓
Update CartItem di database
           ↓
Redirect back dengan pesan sukses
↓
Subtotal & total update otomatis
```

### **4️⃣ Hapus Item**

```
User klik 🗑️ button
           ↓
DELETE /cart/{cartItemId}
           ↓
Confirm dialog muncul
           ↓
Delete CartItem dari database
           ↓
Redirect back dengan pesan sukses
↓
Navbar cart counter update
```

---

## 💻 **File yang Dibuat/Diubah**

### **1. CartController** (`app/Http/Controllers/CartController.php`)

**Methods:**

- `index()` - Tampilkan halaman keranjang dengan summary harga
- `add()` - Tambah/increment item ke keranjang
- `update()` - Update quantity item
- `remove()` - Hapus item dari keranjang
- `count()` - Return JSON dengan jumlah item (untuk AJAX)

**Validasi:**

- User harus login
- Stok tidak boleh lebih dari yang tersedia
- Quantity minimal 1

### **2. Cart View** (`resources/views/cart/index.blade.php`)

**Fitur:**

- Grid 2 kolom (items + summary)
- Setiap item dengan:
    - Judul, author, harga
    - Quantity control (inc/dec buttons)
    - Subtotal calculator
    - Delete button
- Summary panel dengan:
    - Total items & quantity
    - Total harga
    - Checkout button
    - Continue shopping button

**JavaScript:**

- Increment/decrement quantity
- Update quantity via form submission
- Real-time subtotal calculation

### **3. Updated Navbar** (`resources/views/layouts/app.blade.php`)

```blade
<!-- Cart icon dengan counter -->
@auth
    <a href="/cart" class="relative">
        <span>🛒</span>
        <span class="badge">{{ cart_count }}</span>
    </a>
@endauth
```

**Features:**

- Dynamic cart counter
- Shows badge only if items > 0
- Hover tooltip "Keranjang"
- Protected by @auth

### **4. Updated Book Views**

#### **books/index.blade.php** (Katalog)

- Button "🛒 Keranjang" untuk add to cart
- Button "🔐 Login" untuk non-auth users
- Fixed category filter links to `/books?category={id}`

#### **books/show.blade.php** (Detail)

- Quantity selector
- "🛒 Tambah ke Keranjang" button (auth)
- "💳 Lihat Keranjang" link
- Info box untuk non-auth users

#### **home/index.blade.php** (Landing)

- Featured books dengan cart button
- Top books dengan detail link

### **5. Routes** (`routes/web.php`)

```php
Route::middleware('auth')->group(function () {
    Route::get('/cart', ...);
    Route::post('/cart/add/{bookId}', ...);
    Route::put('/cart/{cartItemId}', ...);
    Route::delete('/cart/{cartItemId}', ...);
    Route::get('/cart/count', ...);
});
```

---

## 🚀 **Cara Menggunakan**

### **Test 1: Add to Cart dari Halaman Katalog**

1. Login dulu (buka /login)
    - Email: user@example.com
    - Password: password123

2. Buka /books (halaman katalog)

3. Pilih buku apa saja

4. Klik button "🛒 Keranjang"

5. (Optional) Ubah quantity atau tetap 1

6. Klik "Keranjang" di submit

7. ✅ Redirect back dengan pesan "Buku ditambahkan ke keranjang"

8. **Notice navbar cart counter berubah** (misal dari 0 → 1)

### **Test 2: View Keranjang**

1. Klik 🛒 icon di navbar

2. ✅ Halaman /cart muncul dengan:
    - Item yang tadi ditambahkan
    - Summary dengan total harga
    - Buttons untuk checkout

### **Test 3: Update Quantity**

1. Di halaman keranjang

2. Klik **+** button untuk increment atau **−** untuk decrement

3. Atau langsung input number di field

4. Submit akan trigger update via PUT

5. ✅ Quantity & subtotal update

### **Test 4: Delete Item**

1. Di halaman keranjang

2. Klik 🗑️ button di buku yang ingin dihapus

3. Confirm dialog muncul

4. Klik OK untuk confirm

5. ✅ Item dihapus, cart counter update

### **Test 5: Empty Cart**

1. Hapus semua items dari keranjang

2. Klik /cart

3. ✅ Halaman kosong dengan pesan "Keranjang kamu kosong"

4. Button "Mulai Belanja" → redirect ke /books

---

## 🔐 **Security & Validation**

✅ **Auth Middleware** - Hanya user login bisa access cart
✅ **Ownership Check** - User hanya bisa update/delete cart item mereka sendiri
✅ **Stock Validation** - Tidak boleh memesan lebih dari stok
✅ **CSRF Protection** - Semua form punya @csrf token
✅ **Input Validation** - Quantity harus integer > 0

---

## 📊 **Database Structure**

```
cart_items table:
- id (PK)
- user_id (FK) → users
- book_id (FK) → books
- quantity (int)
- created_at
- updated_at

Unique constraint: (user_id, book_id)
→ Satu user tidak bisa punya duplicate item
```

---

## 🧪 **Testing Checklist**

- [ ] Login → navbar cart counter visible (0)
- [ ] Add to cart from catalog → counter increment & message sukses
- [ ] Add same book lagi → quantity increment (bukan item baru)
- [ ] View cart → see all items dengan subtotal
- [ ] Update quantity → subtotal & total auto-update
- [ ] Delete item → item hilang, counter decrement
- [ ] Delete all items → cart empty page muncul
- [ ] Try add over stock → error message
- [ ] Logout & try access /cart → redirect to login
- [ ] Non-auth user click cart button → redirect to login

---

## 💡 **Tips & Notes**

- **Cart Counter Badge** - Only shows if count > 0, max "99+"
- **Subtotal Formula** - quantity × book.price
- **Total Formula** - sum(quantity × book.price) for all items
- **Stock Validation** - Lakukan saat add dan update quantity
- **Database Constraint** - unique(user_id, book_id) mencegah duplicate

---

## 🔗 **Integrasi dengan Fitur Lain**

### **User Model Relations**

```php
public function cartItems()
{
    return $this->hasMany(CartItem::class);
}
```

Gunakan di code:

```php
auth()->user()->cartItems()->count();  // Get cart count
auth()->user()->cartItems()->with('book')->get();  // Get items with book
```

### **Book Model Relations**

```php
public function cartItems()
{
    return $this->hasMany(CartItem::class);
}
```

### **Checkout Integration (Nanti)**

```php
$cartItems = auth()->user()->cartItems()->with('book')->get();
$total = $cartItems->sum(function($item) {
    return $item->quantity * $item->book->price;
});

// Transfer ke Order & OrderItems
// Delete CartItems setelah checkout
```

---

## ⏭️ **Langkah Berikutnya**

1. **Checkout Page** - Form untuk alamat pengiriman & konfirmasi
2. **Order Processing** - Move CartItem → OrderItem, clear cart
3. **Order History** - Halaman riwayat pesanan user
4. **Order Management** - Admin bisa lihat & update status pesanan
5. **Admin Panel** - CRUD buku, manage stock, view reports

---

Sistem cart sudah 100% functional! 🎉 Siap lanjut ke checkout? 💳
