# 🗄️ Database Structure - Brun Pedia

Dokumentasi lengkap struktur database e-commerce Brun Pedia dengan sistem user, seller, dan admin.

---

## 📋 Daftar Tabel

1. **users** - Tabel pengguna (Pembeli, Penjual, Admin)
2. **categories** - Kategori buku
3. **books** - Data buku
4. **carts** - Keranjang belanja per user
5. **cart_items** - Item di dalam keranjang
6. **orders** - Pesanan
7. **order_items** - Item dalam pesanan
8. **wishlists** - Wishlist favorit
9. **reviews** - Review/rating buku
10. **payments** - Data pembayaran
11. **shipments** - Data pengiriman

---

## 🔑 Tabel USERS

**Tujuan**: Menyimpan data semua pengguna (pembeli, penjual, admin)

### Struktur:

```sql
CREATE TABLE users (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  email VARCHAR(255) UNIQUE NOT NULL,
  email_verified_at TIMESTAMP NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('user', 'seller', 'admin') DEFAULT 'user',
  remember_token VARCHAR(100) NULL,
  created_at TIMESTAMP,
  updated_at TIMESTAMP
);
```

### Kolom:

| Kolom             | Tipe         | Keterangan        |
| ----------------- | ------------ | ----------------- |
| id                | BIGINT       | Primary key       |
| name              | VARCHAR(255) | Nama pengguna     |
| email             | VARCHAR(255) | Email unik        |
| email_verified_at | TIMESTAMP    | Verifikasi email  |
| password          | VARCHAR(255) | Password (hashed) |
| role              | ENUM         | user/seller/admin |
| remember_token    | VARCHAR(100) | Token remember me |
| created_at        | TIMESTAMP    | Waktu dibuat      |
| updated_at        | TIMESTAMP    | Waktu diupdate    |

### Relasi:

- `hasMany` → Orders
- `hasMany` → CartItems
- `hasMany` → Wishlists
- `hasMany` → Reviews
- `hasMany` → Books (jika role = seller)
- `hasOne` → Carts

---

## 📚 Tabel CATEGORIES

**Tujuan**: Menyimpan kategori buku

### Struktur:

```sql
CREATE TABLE categories (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  name VARCHAR(255) UNIQUE NOT NULL,
  description TEXT NULL,
  created_at TIMESTAMP,
  updated_at TIMESTAMP
);
```

### Kolom:

| Kolom       | Tipe         | Keterangan         |
| ----------- | ------------ | ------------------ |
| id          | BIGINT       | Primary key        |
| name        | VARCHAR(255) | Nama kategori      |
| description | TEXT         | Deskripsi kategori |
| created_at  | TIMESTAMP    | Waktu dibuat       |
| updated_at  | TIMESTAMP    | Waktu diupdate     |

### Relasi:

- `hasMany` → Books

---

## 📖 Tabel BOOKS

**Tujuan**: Menyimpan data buku dan stok

### Struktur:

```sql
CREATE TABLE books (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  title VARCHAR(255) NOT NULL,
  author VARCHAR(255) NOT NULL,
  description TEXT NULL,
  price DECIMAL(10,2) NOT NULL,
  stock INT DEFAULT 0,
  isbn VARCHAR(20) UNIQUE NULL,
  cover_image VARCHAR(255) NULL,
  category_id BIGINT NOT NULL,
  seller_id BIGINT NOT NULL,
  created_at TIMESTAMP,
  updated_at TIMESTAMP,
  FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE,
  FOREIGN KEY (seller_id) REFERENCES users(id) ON DELETE CASCADE
);
```

### Kolom:

| Kolom       | Tipe          | Keterangan                     |
| ----------- | ------------- | ------------------------------ |
| id          | BIGINT        | Primary key                    |
| title       | VARCHAR(255)  | Judul buku                     |
| author      | VARCHAR(255)  | Penulis                        |
| description | TEXT          | Deskripsi panjang              |
| price       | DECIMAL(10,2) | Harga buku                     |
| stock       | INT           | Jumlah stok                    |
| isbn        | VARCHAR(20)   | ISBN (unique)                  |
| cover_image | VARCHAR(255)  | Path gambar cover              |
| category_id | BIGINT        | Foreign key ke categories      |
| seller_id   | BIGINT        | Foreign key ke users (penjual) |
| created_at  | TIMESTAMP     | Waktu dibuat                   |
| updated_at  | TIMESTAMP     | Waktu diupdate                 |

### Relasi:

- `belongsTo` → Category
- `belongsTo` → User (seller)
- `hasMany` → CartItems
- `hasMany` → OrderItems
- `hasMany` → Reviews
- `hasMany` → Wishlists

---

## 🛒 Tabel CARTS

**Tujuan**: Menyimpan keranjang belanja per user

### Struktur:

```sql
CREATE TABLE carts (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  user_id BIGINT UNIQUE NOT NULL,
  created_at TIMESTAMP,
  updated_at TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
```

### Kolom:

| Kolom      | Tipe      | Keterangan                    |
| ---------- | --------- | ----------------------------- |
| id         | BIGINT    | Primary key                   |
| user_id    | BIGINT    | Foreign key ke users (unique) |
| created_at | TIMESTAMP | Waktu dibuat                  |
| updated_at | TIMESTAMP | Waktu diupdate                |

### Relasi:

- `belongsTo` → User
- `hasMany` → CartItems

---

## 🏪 Tabel CART_ITEMS

**Tujuan**: Menyimpan item/buku dalam keranjang

### Struktur:

```sql
CREATE TABLE cart_items (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  cart_id BIGINT NOT NULL,
  book_id BIGINT NOT NULL,
  quantity INT DEFAULT 1,
  created_at TIMESTAMP,
  updated_at TIMESTAMP,
  UNIQUE (cart_id, book_id),
  FOREIGN KEY (cart_id) REFERENCES carts(id) ON DELETE CASCADE,
  FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE
);
```

### Kolom:

| Kolom      | Tipe      | Keterangan           |
| ---------- | --------- | -------------------- |
| id         | BIGINT    | Primary key          |
| cart_id    | BIGINT    | Foreign key ke carts |
| book_id    | BIGINT    | Foreign key ke books |
| quantity   | INT       | Jumlah barang        |
| created_at | TIMESTAMP | Waktu dibuat         |
| updated_at | TIMESTAMP | Waktu diupdate       |

**Constraint**: Unique (cart_id, book_id) - satu user tidak boleh menambah buku yang sama 2x

### Relasi:

- `belongsTo` → Cart
- `belongsTo` → Book

---

## 📦 Tabel ORDERS

**Tujuan**: Menyimpan riwayat pesanan

### Struktur:

```sql
CREATE TABLE orders (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  user_id BIGINT NOT NULL,
  total_price DECIMAL(12,2) NOT NULL,
  status ENUM('pending', 'completed', 'cancelled') DEFAULT 'pending',
  customer_name VARCHAR(255) NULL,
  customer_phone VARCHAR(20) NULL,
  shipping_address TEXT NULL,
  city VARCHAR(100) NULL,
  postal_code VARCHAR(10) NULL,
  notes TEXT NULL,
  created_at TIMESTAMP,
  updated_at TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
```

### Kolom:

| Kolom            | Tipe          | Keterangan                  |
| ---------------- | ------------- | --------------------------- |
| id               | BIGINT        | Primary key                 |
| user_id          | BIGINT        | Foreign key ke users        |
| total_price      | DECIMAL(12,2) | Total harga order           |
| status           | ENUM          | pending/completed/cancelled |
| customer_name    | VARCHAR(255)  | Nama penerima               |
| customer_phone   | VARCHAR(20)   | No hp penerima              |
| shipping_address | TEXT          | Alamat pengiriman           |
| city             | VARCHAR(100)  | Kota                        |
| postal_code      | VARCHAR(10)   | Kode pos                    |
| notes            | TEXT          | Catatan pesanan             |
| created_at       | TIMESTAMP     | Waktu dibuat                |
| updated_at       | TIMESTAMP     | Waktu diupdate              |

### Relasi:

- `belongsTo` → User
- `hasMany` → OrderItems
- `hasMany` → Payments
- `hasMany` → Shipments

---

## 📋 Tabel ORDER_ITEMS

**Tujuan**: Menyimpan detail item dalam pesanan

### Struktur:

```sql
CREATE TABLE order_items (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  order_id BIGINT NOT NULL,
  book_id BIGINT NOT NULL,
  quantity INT NOT NULL,
  price_per_item DECIMAL(10,2) NOT NULL,
  created_at TIMESTAMP,
  updated_at TIMESTAMP,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
  FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE RESTRICT
);
```

### Kolom:

| Kolom          | Tipe          | Keterangan                           |
| -------------- | ------------- | ------------------------------------ |
| id             | BIGINT        | Primary key                          |
| order_id       | BIGINT        | Foreign key ke orders                |
| book_id        | BIGINT        | Foreign key ke books                 |
| quantity       | INT           | Jumlah barang                        |
| price_per_item | DECIMAL(10,2) | Harga pada saat pembelian (snapshot) |
| created_at     | TIMESTAMP     | Waktu dibuat                         |
| updated_at     | TIMESTAMP     | Waktu diupdate                       |

**Notes**: price_per_item disimpan sebagai snapshot harga saat pembelian.

### Relasi:

- `belongsTo` → Order
- `belongsTo` → Book

---

## ❤️ Tabel WISHLISTS

**Tujuan**: Menyimpan buku favorit/wishlist user

### Struktur:

```sql
CREATE TABLE wishlists (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  user_id BIGINT NOT NULL,
  book_id BIGINT NOT NULL,
  created_at TIMESTAMP,
  updated_at TIMESTAMP,
  UNIQUE (user_id, book_id),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE
);
```

### Kolom:

| Kolom      | Tipe      | Keterangan           |
| ---------- | --------- | -------------------- |
| id         | BIGINT    | Primary key          |
| user_id    | BIGINT    | Foreign key ke users |
| book_id    | BIGINT    | Foreign key ke books |
| created_at | TIMESTAMP | Waktu dibuat         |
| updated_at | TIMESTAMP | Waktu diupdate       |

**Constraint**: Unique (user_id, book_id) - satu user tidak boleh wishlist buku yang sama 2x

### Relasi:

- `belongsTo` → User
- `belongsTo` → Book

---

## ⭐ Tabel REVIEWS

**Tujuan**: Menyimpan rating dan review buku dari user

### Struktur:

```sql
CREATE TABLE reviews (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  user_id BIGINT NOT NULL,
  book_id BIGINT NOT NULL,
  rating TINYINT UNSIGNED CHECK (rating >= 1 AND rating <= 5),
  comment TEXT NULL,
  created_at TIMESTAMP,
  updated_at TIMESTAMP,
  UNIQUE (user_id, book_id),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE
);
```

### Kolom:

| Kolom      | Tipe      | Keterangan           |
| ---------- | --------- | -------------------- |
| id         | BIGINT    | Primary key          |
| user_id    | BIGINT    | Foreign key ke users |
| book_id    | BIGINT    | Foreign key ke books |
| rating     | TINYINT   | Rating 1-5           |
| comment    | TEXT      | Komentar/review      |
| created_at | TIMESTAMP | Waktu dibuat         |
| updated_at | TIMESTAMP | Waktu diupdate       |

**Constraint**:

- Unique (user_id, book_id) - satu user hanya boleh 1 review per buku
- rating: 1-5

### Relasi:

- `belongsTo` → User
- `belongsTo` → Book

---

## 💳 Tabel PAYMENTS

**Tujuan**: Menyimpan data pembayaran

### Struktur:

```sql
CREATE TABLE payments (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  order_id BIGINT NOT NULL,
  method ENUM('credit_card', 'debit_card', 'bank_transfer', 'e_wallet') DEFAULT 'bank_transfer',
  status ENUM('pending', 'processing', 'completed', 'failed') DEFAULT 'pending',
  transaction_id VARCHAR(255) UNIQUE NULL,
  amount DECIMAL(12,2) NOT NULL,
  notes TEXT NULL,
  created_at TIMESTAMP,
  updated_at TIMESTAMP,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
);
```

### Kolom:

| Kolom          | Tipe          | Keterangan                          |
| -------------- | ------------- | ----------------------------------- |
| id             | BIGINT        | Primary key                         |
| order_id       | BIGINT        | Foreign key ke orders               |
| method         | ENUM          | Metode pembayaran                   |
| status         | ENUM          | pending/processing/completed/failed |
| transaction_id | VARCHAR(255)  | ID transaksi (unique)               |
| amount         | DECIMAL(12,2) | Jumlah pembayaran                   |
| notes          | TEXT          | Catatan pembayaran                  |
| created_at     | TIMESTAMP     | Waktu dibuat                        |
| updated_at     | TIMESTAMP     | Waktu diupdate                      |

### Payment Methods:

- `credit_card` - Kartu kredit
- `debit_card` - Kartu debit
- `bank_transfer` - Transfer bank
- `e_wallet` - E-wallet (GCash, OVO, Dana, dll)

### Relasi:

- `belongsTo` → Order

---

## 🚚 Tabel SHIPMENTS

**Tujuan**: Menyimpan data pengiriman barang

### Struktur:

```sql
CREATE TABLE shipments (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  order_id BIGINT NOT NULL,
  courier ENUM('jne', 'tiki', 'pos', 'grab', 'gojek', 'custom') DEFAULT 'jne',
  tracking_number VARCHAR(255) UNIQUE NULL,
  status ENUM('pending', 'picked_up', 'in_transit', 'out_for_delivery', 'delivered', 'failed') DEFAULT 'pending',
  address TEXT NULL,
  shipped_at TIMESTAMP NULL,
  delivered_at TIMESTAMP NULL,
  created_at TIMESTAMP,
  updated_at TIMESTAMP,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
);
```

### Kolom:

| Kolom           | Tipe         | Keterangan            |
| --------------- | ------------ | --------------------- |
| id              | BIGINT       | Primary key           |
| order_id        | BIGINT       | Foreign key ke orders |
| courier         | ENUM         | Kurir pengiriman      |
| tracking_number | VARCHAR(255) | Nomor resi            |
| status          | ENUM         | Status pengiriman     |
| address         | TEXT         | Alamat pengiriman     |
| shipped_at      | TIMESTAMP    | Waktu dikirim         |
| delivered_at    | TIMESTAMP    | Waktu diterima        |
| created_at      | TIMESTAMP    | Waktu dibuat          |
| updated_at      | TIMESTAMP    | Waktu diupdate        |

### Couriers:

- `jne` - JNE
- `tiki` - TIKI
- `pos` - Pos Indonesia
- `grab` - GrabExpress
- `gojek` - GoSend
- `custom` - Kurir sendiri

### Statuses:

- `pending` - Menunggu pickup
- `picked_up` - Sudah diambil kurir
- `in_transit` - Sedang dalam perjalanan
- `out_for_delivery` - Sedang diantar
- `delivered` - Sudah diterima
- `failed` - Pengiriman gagal

### Relasi:

- `belongsTo` → Order

---

## 🔗 Relasi Antar Tabel (ER Diagram)

```
users (1) ──── (N) orders
  │
  ├─── (1) ──── (N) carts (1) ──── (N) cart_items (N) ── books
  │
  ├─── (N) wishlists (N) ── books
  │
  ├─── (N) reviews (N) ── books
  │
  └─── (N) books (seller) [jika role=seller]

categories (1) ──── (N) books

orders (1) ──── (N) order_items (N) ── books
  │
  ├─── (N) payments
  │
  └─── (N) shipments
```

### Relasi Utama:

#### User Relasi:

```
User
├── hasMany(Order)
├── hasMany(CartItem)
├── hasMany(Wishlist)
├── hasMany(Review)
├── hasOne(Cart)
└── hasMany(Book, 'seller_id')  [jika role=seller]
```

#### Book Relasi:

```
Book
├── belongsTo(Category)
├── belongsTo(User, 'seller_id')
├── hasMany(CartItem)
├── hasMany(OrderItem)
├── hasMany(Review)
└── hasMany(Wishlist)
```

#### Order Relasi:

```
Order
├── belongsTo(User)
├── hasMany(OrderItem)
├── hasMany(Payment)
└── hasMany(Shipment)
```

---

## 📊 Query Contoh

### 1. Dapatkan daftar buku beserta reviewer:

```php
$books = Book::with('reviews.user', 'category', 'seller')->get();
```

### 2. Dapatkan cart user dengan total harga:

```php
$cart = Cart::with('items.book')->where('user_id', auth()->id())->first();
$totalPrice = $cart->items->sum(function($item) {
    return $item->quantity * $item->book->price;
});
```

### 3. Dapatkan order dengan status 'completed' beserta payment info:

```php
$orders = Order::where('status', 'completed')
    ->with('items.book', 'payments', 'shipments')
    ->get();
```

### 4. Dapatkan buku favorit (wishlist) user:

```php
$wishlist = Wishlist::where('user_id', auth()->id())
    ->with('book')
    ->get();
```

### 5. Dapatkan rating rata-rata buku:

```php
$avgRating = Review::where('book_id', $bookId)->avg('rating');
$reviewCount = Review::where('book_id', $bookId)->count();
```

---

## ✅ Best Practice yang Diterapkan

1. **Foreign Keys** - Semua relasi dengan FOREIGN KEY + ON DELETE CASCADE/RESTRICT
2. **Unique Constraints** - Untuk mencegah duplikasi data
3. **Enum Fields** - Untuk field dengan nilai terbatas (role, status, method)
4. **Decimal untuk Harga** - DECIMAL(10,2) atau DECIMAL(12,2) untuk presisi
5. **Timestamps** - created_at & updated_at untuk audit trail
6. **Indexes** - Foreign key otomatis di-index
7. **Snapshot Data** - price_per_item di order_items (tidak mengikuti perubahan harga)
8. **Proper Naming** - snake_case untuk kolom, PascalCase untuk model
9. **Documentation** - JSDoc comments di semua model

---

## 🚀 Migration Commands

```bash
# Jalankan semua migration
php artisan migrate

# Rollback semua migration
php artisan migrate:rollback

# Refresh database (rollback + migrate)
php artisan migrate:refresh

# Seeding data
php artisan db:seed

# Refresh + Seed
php artisan migrate:refresh --seed
```

---

## 📝 Catatan

- Semua id menggunakan BIGINT untuk scalability
- Harga menggunakan DECIMAL untuk presisi finansial
- Price dalam order_items adalah snapshot (mencegah perubahan retrospektif)
- Seller adalah User dengan role='seller'
- Admin adalah User dengan role='admin'
- Pembeli adalah User dengan role='user'

---

**Dibuat untuk**: Brun Pedia E-Commerce Platform  
**Database**: MySQL 8.0+  
**ORM**: Eloquent (Laravel)
