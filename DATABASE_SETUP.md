# ⚙️ Database Setup Guide - Brun Pedia

Panduan lengkap untuk setup dan menjalankan database Brun Pedia.

---

## 📋 Checklist Migration

| No  | Migration File                                         | Tabel       | Status | Keterangan                            |
| --- | ------------------------------------------------------ | ----------- | ------ | ------------------------------------- |
| 1   | 0001_01_01_000000_create_users_table                   | users       | ✅     | User dengan role field                |
| 2   | 2024_01_02_000008_add_role_to_users_table              | users       | ✅     | Tambah role field                     |
| 3   | 2024_01_02_000009_update_role_enum_to_users_table      | users       | ✅     | Update role enum ke user/seller/admin |
| 4   | 2024_01_02_000003_create_categories_table              | categories  | ✅     | Kategori buku                         |
| 5   | 2024_01_02_000004_create_books_table                   | books       | ✅     | Data buku                             |
| 6   | 2024_01_02_000010_add_seller_id_to_books_table         | books       | ✅     | Tambah seller_id FK                   |
| 7   | 2024_01_02_000005_create_cart_items_table              | cart_items  | ✅     | Item keranjang (original)             |
| 8   | 2024_01_02_000011_create_carts_table                   | carts       | ✅     | Tabel carts                           |
| 9   | 2024_01_02_000012_link_cart_items_to_carts             | cart_items  | ✅     | Link cart_items ke carts              |
| 10  | 2024_01_02_000006_create_orders_table                  | orders      | ✅     | Data pesanan                          |
| 11  | 2024_01_02_000007_create_order_items_table             | order_items | ✅     | Item dalam pesanan                    |
| 12  | 2024_01_02_000017_add_shipping_details_to_orders_table | orders      | ✅     | Tambah shipping info                  |
| 13  | 2024_01_02_000013_create_wishlists_table               | wishlists   | ✅     | Wishlist user                         |
| 14  | 2024_01_02_000014_create_reviews_table                 | reviews     | ✅     | Review/rating buku                    |
| 15  | 2024_01_02_000015_create_payments_table                | payments    | ✅     | Data pembayaran                       |
| 16  | 2024_01_02_000016_create_shipments_table               | shipments   | ✅     | Data pengiriman                       |

---

## 🚀 Setup Langkah demi Langkah

### 1. Setup Database MySQL

```bash
# Login ke MySQL
mysql -u root -p

# Buat database
CREATE DATABASE brun_pedia CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

# Exit
exit
```

### 2. Update File `.env`

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=brun_pedia
DB_USERNAME=root
DB_PASSWORD=          # Kosong jika tidak ada password
```

### 3. Jalankan Migration

```bash
# Jalankan semua migration
php artisan migrate

# Atau dengan seeding
php artisan migrate --seed
```

### 4. Verify Database

```bash
# Check table structure
php artisan tinker
>>> Schema::getTables()

# Check migrations status
php artisan migrate:status
```

---

## 📦 Model & Migration File

### Model Files Created:

```
app/Models/
├── User.php ✅ (Updated)
├── Book.php ✅ (Updated)
├── Category.php ✅ (Already exists)
├── Cart.php ✅ (New)
├── CartItem.php ✅ (Updated)
├── Order.php ✅ (Updated)
├── OrderItem.php ✅ (Already exists)
├── Wishlist.php ✅ (New)
├── Review.php ✅ (New)
├── Payment.php ✅ (New)
└── Shipment.php ✅ (New)
```

### Migration Files Created:

```
database/migrations/
├── 0001_01_01_000000_create_users_table.php (Already exists)
├── 2024_01_02_000003_create_categories_table.php (Already exists)
├── 2024_01_02_000004_create_books_table.php (Already exists)
├── 2024_01_02_000005_create_cart_items_table.php (Already exists)
├── 2024_01_02_000006_create_orders_table.php (Already exists)
├── 2024_01_02_000007_create_order_items_table.php (Already exists)
├── 2024_01_02_000008_add_role_to_users_table.php (Already exists)
├── 2024_01_02_000009_update_role_enum_to_users_table.php (Already exists)
├── 2024_01_02_000010_add_seller_id_to_books_table.php ✅ (New)
├── 2024_01_02_000011_create_carts_table.php ✅ (New)
├── 2024_01_02_000012_link_cart_items_to_carts.php ✅ (New)
├── 2024_01_02_000013_create_wishlists_table.php ✅ (New)
├── 2024_01_02_000014_create_reviews_table.php ✅ (New)
├── 2024_01_02_000015_create_payments_table.php ✅ (New)
├── 2024_01_02_000016_create_shipments_table.php ✅ (New)
└── 2024_01_02_000017_add_shipping_details_to_orders_table.php ✅ (New)
```

---

## 🔗 Relasi Model Sudah Dikonfigurasi

### User Model:

```php
// Relationships
$user->orders();          // HasMany: User → Orders
$user->cart();            // HasOne: User → Cart
$user->cartItems();       // HasMany: User → CartItems (legacy)
$user->books();           // HasMany: User (seller) → Books
$user->wishlists();       // HasMany: User → Wishlists
$user->reviews();         // HasMany: User → Reviews

// Helper methods
$user->isAdmin();         // Check role = admin
$user->isSeller();        // Check role = seller
$user->isRegularUser();   // Check role = user
```

### Book Model:

```php
// Relationships
$book->category();        // BelongsTo: Book → Category
$book->seller();          // BelongsTo: Book → User (seller)
$book->cartItems();       // HasMany: Book → CartItems
$book->orderItems();      // HasMany: Book → OrderItems
$book->reviews();         // HasMany: Book → Reviews
$book->wishlists();       // HasMany: Book → Wishlists

// Attributes
$book->averageRating;     // Get average rating dari reviews
$book->reviewCount;       // Get jumlah reviews

// Scopes
Book::byCategory($id);    // Filter by category
Book::search($keyword);   // Search by title/author
Book::available();        // Filter where stock > 0
```

### Cart Model:

```php
// Relationships
$cart->user();            // BelongsTo: Cart → User
$cart->items();           // HasMany: Cart → CartItems

// Methods
$cart->getTotalItems();   // Total items quantity
$cart->getTotalPrice();   // Total price dari semua items
$cart->clear();           // Kosongkan keranjang
```

### Order Model:

```php
// Relationships
$order->user();           // BelongsTo: Order → User
$order->items();          // HasMany: Order → OrderItems
$order->payments();       // HasMany: Order → Payments
$order->shipments();      // HasMany: Order → Shipments

// Methods
$order->isPaid();         // Check if paid
$order->isShipped();      // Check if shipped
$order->isDelivered();    // Check if delivered

// Scopes
Order::byStatus($status); // Filter by status
```

### Review Model:

```php
// Relationships
$review->user();          // BelongsTo: Review → User
$review->book();          // BelongsTo: Review → Book

// Scopes
Review::byRating($rating);      // Filter berdasarkan rating
Review::recent($days);          // Get recent reviews
```

### Payment Model:

```php
// Relationships
$payment->order();        // BelongsTo: Payment → Order

// Methods
$payment->isCompleted();  // Check if completed

// Scopes
Payment::completed();     // Filter status = completed
Payment::pending();       // Filter status = pending
Payment::failed();        // Filter status = failed
```

### Shipment Model:

```php
// Relationships
$shipment->order();       // BelongsTo: Shipment → Order

// Methods
$shipment->isDelivered(); // Check if delivered
$shipment->isInTransit(); // Check if in transit

// Scopes
Shipment::shipped();      // Filter shipped_at not null
Shipment::delivered();    // Filter status = delivered
Shipment::inTransit();    // Filter status = in_transit
```

---

## 💡 Contoh Penggunaan

### Tambah Buku (Seller):

```php
$book = auth()->user()->books()->create([
    'title' => 'Laravel Mastery',
    'author' => 'John Doe',
    'description' => 'Complete Laravel guide',
    'price' => 150000,
    'stock' => 100,
    'isbn' => '978-1234567890',
    'category_id' => 1,
]);
```

### Tambah ke Keranjang:

```php
$user = auth()->user();
$cart = $user->cart ?? $user->cart()->create();

$cart->items()->create([
    'book_id' => 1,
    'quantity' => 2,
]);
```

### Buat Order:

```php
$order = auth()->user()->orders()->create([
    'total_price' => 300000,
    'status' => 'pending',
    'customer_name' => 'John Doe',
    'customer_phone' => '081234567890',
    'shipping_address' => 'Jl. Example No. 123',
    'city' => 'Jakarta',
    'postal_code' => '12345',
]);

// Add items dari cart
foreach ($cart->items as $item) {
    $order->items()->create([
        'book_id' => $item->book_id,
        'quantity' => $item->quantity,
        'price_per_item' => $item->book->price,
    ]);
}

// Clear cart
$cart->clear();
```

### Tambah Review:

```php
Review::create([
    'user_id' => $userId,
    'book_id' => $bookId,
    'rating' => 5,
    'comment' => 'Buku yang sangat bagus!',
]);
```

### Proses Pembayaran:

```php
$payment = $order->payments()->create([
    'method' => 'bank_transfer',
    'amount' => $order->total_price,
    'status' => 'processing',
    'transaction_id' => 'TXN-' . uniqid(),
]);
```

### Update Status Pengiriman:

```php
$shipment = $order->shipments()->create([
    'courier' => 'jne',
    'tracking_number' => 'ABC123DEF456',
    'address' => $order->shipping_address,
    'status' => 'pending',
]);

// Saat dikirim
$shipment->update([
    'status' => 'picked_up',
    'shipped_at' => now(),
]);
```

---

## 🔍 Query Testing

### Test di Tinker:

```bash
php artisan tinker

# Create user
$user = User::factory()->create(['role' => 'user']);

# Create seller
$seller = User::factory()->create(['role' => 'seller']);

# Create category
$category = Category::create(['name' => 'Teknologi']);

# Create book
$book = Book::create([
    'title' => 'Laravel Guide',
    'author' => 'Taylor Otwell',
    'price' => 150000,
    'stock' => 50,
    'category_id' => $category->id,
    'seller_id' => $seller->id,
]);

# Create wishlist
$wishlist = Wishlist::create([
    'user_id' => $user->id,
    'book_id' => $book->id,
]);

# Get with relations
$book->load('category', 'seller', 'reviews');

# Get recommendations
$topBooks = Book::withCount('reviews')->orderBy('reviews_count', 'desc')->limit(5)->get();
```

---

## ⚠️ Troubleshooting

### Error: "SQLSTATE[42S01]: Table already exists"

```bash
# Solution: Rollback migrations
php artisan migrate:rollback

# Then run again
php artisan migrate
```

### Error: "Unknown column 'seller_id' in 'field list'"

```bash
# Solution: Run the add_seller_id migration
php artisan migrate --path=database/migrations/2024_01_02_000010_add_seller_id_to_books_table.php
```

### Error: "Integrity constraint violation"

```bash
# Biasanya karena foreign key conflict
# Check relationship dan pastikan parent record ada

# Reset database (WARNING: WILL DELETE ALL DATA)
php artisan migrate:refresh --seed
```

### Verify Database Connection

```bash
php artisan tinker
>>> DB::connection()->getPdo()
>>> DB::table('users')->count()
```

---

## 📊 Database Diagram (SQL)

```sql
-- Verify database structure
SHOW TABLES;

-- Check users table
DESC users;

-- Check books table
DESC books;

-- Check foreign keys
SELECT CONSTRAINT_NAME, TABLE_NAME, COLUMN_NAME, REFERENCED_TABLE_NAME, REFERENCED_COLUMN_NAME
FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE
WHERE TABLE_SCHEMA = 'brun_pedia'
AND REFERENCED_TABLE_NAME IS NOT NULL;
```

---

## ✅ Verification Checklist

- [ ] Database `brun_pedia` dibuat
- [ ] `.env` DB_DATABASE dan credentials benar
- [ ] Migration berjalan tanpa error
- [ ] Semua 11 tabel ada: users, categories, books, carts, cart_items, orders, order_items, wishlists, reviews, payments, shipments
- [ ] Foreign keys terbentuk dengan benar
- [ ] Models di `app/Models/` lengkap
- [ ] Relasi di model sudah dikonfigurasi
- [ ] Bisa membuat/read/update/delete dari Tinker

---

**Dokumentasi**: Brun Pedia Database Setup  
**Database**: MySQL 8.0+  
**ORM**: Laravel Eloquent  
**Status**: ✅ Ready for Production
