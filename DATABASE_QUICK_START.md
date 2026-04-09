# 🚀 QUICK START GUIDE - Database Setup for Brun Pedia

Complete & ready-to-execute guide untuk setup database Brun Pedia.

---

## ⚡ Quick Setup (5 minutes)

### Step 1: Ensure MySQL is Running

```bash
# Check if MySQL service is running
# For XAMPP: Start MySQL from Control Panel or:
status mysql
```

### Step 2: Create Database in MySQL

```bash
mysql -u root -p
# Or if no password:
mysql -u root

CREATE DATABASE brun_pedia CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
EXIT;
```

### Step 3: Update .env File

```bash
cd c:\xampp\htdocs\Buku_Pedia

# Edit .env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=brun_pedia
DB_USERNAME=root
DB_PASSWORD=          # Leave empty if no password
```

### Step 4: Run Migrations

```bash
php artisan migrate
```

### Step 5: Verify Database

```bash
php artisan tinker
>>> DB::table('users')->count()
>>> Schema::getTables()
>>> exit()
```

✅ **DONE!** Database is ready.

---

## 📊 What Was Created

### 18 Total Migrations:

| #   | File                                  | Status |
| --- | ------------------------------------- | ------ |
| 1-3 | Laravel defaults (users, cache, jobs) | ✅     |
| 4   | categories table                      | ✅     |
| 5   | books table                           | ✅     |
| 6   | orders table                          | ✅     |
| 7   | order_items table                     | ✅     |
| 8   | cart_items table                      | ✅     |
| 9   | add_role_to_users                     | ✅     |
| 10  | update_role_enum_to_users             | ✅     |
| 11  | **add_seller_id_to_books**            | ✅ NEW |
| 12  | **create_carts_table**                | ✅ NEW |
| 13  | **link_cart_items_to_carts**          | ✅ NEW |
| 14  | **create_wishlists_table**            | ✅ NEW |
| 15  | **create_reviews_table**              | ✅ NEW |
| 16  | **create_payments_table**             | ✅ NEW |
| 17  | **create_shipments_table**            | ✅ NEW |
| 18  | **add_shipping_details_to_orders**    | ✅ NEW |

### 11 Models Created/Updated:

```
✅ User.php          (Updated: added relationships)
✅ Book.php          (Updated: added seller, reviews, wishlists)
✅ Category.php      (Already exists)
✅ CartItem.php      (Updated: changed to cart_id based)
✅ Order.php         (Updated: added payments, shipments)
✅ OrderItem.php     (Already exists)
✅ Cart.php          (NEW: Cart model)
✅ Wishlist.php      (NEW: Wishlist model)
✅ Review.php        (NEW: Review model)
✅ Payment.php       (NEW: Payment model)
✅ Shipment.php      (NEW: Shipment model)
```

---

## 🗄️ Database Tables (11 Total)

```
users
  ├─ id | name | email | password | role (user/seller/admin) | timestamps

categories
  ├─ id | name | description | timestamps

books
  ├─ id | title | author | description | price | stock | isbn | cover_image
  ├─ category_id (FK) | seller_id (FK) | timestamps

carts
  ├─ id | user_id (FK, unique) | timestamps

cart_items
  ├─ id | cart_id (FK) | book_id (FK) | quantity | timestamps

orders
  ├─ id | user_id (FK) | total_price | status
  ├─ customer_name | customer_phone | shipping_address | city | postal_code
  ├─ timestamps

order_items
  ├─ id | order_id (FK) | book_id (FK) | quantity | price_per_item | timestamps

wishlists
  ├─ id | user_id (FK) | book_id (FK) | timestamps

reviews
  ├─ id | user_id (FK) | book_id (FK) | rating (1-5) | comment | timestamps

payments
  ├─ id | order_id (FK) | method | status | transaction_id
  ├─ amount | notes | timestamps

shipments
  ├─ id | order_id (FK) | courier | tracking_number | status
  ├─ address | shipped_at | delivered_at | timestamps
```

---

## 🔗 Key Relationships

```php
User
  ├─ hasMany(Order)
  ├─ hasMany(CartItem)     [legacy]
  ├─ hasOne(Cart)          [new]
  ├─ hasMany(Book)         [if seller]
  ├─ hasMany(Wishlist)
  └─ hasMany(Review)

Book
  ├─ belongsTo(Category)
  ├─ belongsTo(User, 'seller_id')
  ├─ hasMany(CartItem)
  ├─ hasMany(OrderItem)
  ├─ hasMany(Review)
  └─ hasMany(Wishlist)

Order
  ├─ belongsTo(User)
  ├─ hasMany(OrderItem)
  ├─ hasMany(Payment)
  └─ hasMany(Shipment)

Cart
  ├─ belongsTo(User)
  └─ hasMany(CartItem)

[And more...]
```

---

## 💻 Testing in Tinker

```bash
php artisan tinker

# Create test data
$category = Category::create(['name' => 'Technology', 'description' => 'Tech books']);
$seller = User::create(['name' => 'John Seller', 'email' => 'seller@example.com', 'password' => bcrypt('password'), 'role' => 'seller']);
$buyer = User::create(['name' => 'Jane Buyer', 'email' => 'buyer@example.com', 'password' => bcrypt('password'), 'role' => 'user']);

$book = Book::create([
    'title' => 'Laravel Mastery',
    'author' => 'Taylor Otwell',
    'description' => 'Complete Laravel guide',
    'price' => 150000,
    'stock' => 50,
    'isbn' => '978-1234567890',
    'category_id' => $category->id,
    'seller_id' => $seller->id,
]);

# Create cart
$cart = $buyer->cart()->create();

# Add to cart
$cart->items()->create(['book_id' => $book->id, 'quantity' => 2]);

# Verify
$cart->items()->with('book')->get();
$buyer->wishlists()->create(['book_id' => $book->id]);
$buyer->reviews()->create(['book_id' => $book->id, 'rating' => 5, 'comment' => 'Great book!']);

# Check relationships
$book->load('seller', 'category', 'reviews', 'wishlists');
$seller->books;
$buyer->orders;
$buyer->wishlists;

exit()
```

---

## 📝 Common Commands

```bash
# Check migration status
php artisan migrate:status

# Rollback last batch
php artisan migrate:rollback

# Rollback ALL migrations
php artisan migrate:rollback --step=100

# Refresh database (WARNING: DELETE ALL DATA)
php artisan migrate:refresh

# Refresh with seeding
php artisan migrate:refresh --seed

# Run specific migration
php artisan migrate --path=database/migrations/2024_01_02_000010_add_seller_id_to_books_table.php

# Check database info
php artisan tinker
>>> DB::select("SHOW TABLES")
>>> DB::select("SHOW COLUMNS FROM books")
>>> Schema::hasTable('books')
>>> exit()
```

---

## ✅ Verification Checklist

After running migrations, verify:

- [ ] Database `brun_pedia` exists
- [ ] 11 tables exist in database
- [ ] All foreign keys created
- [ ] Models in `app/Models/` have relationships
- [ ] Can create user, book, order in Tinker
- [ ] Relationships work: `$user->orders`, `$book->seller`, etc
- [ ] Migration status shows all as "Ran"

---

## 🎯 Next Steps

### 1. Create Seeders (Sample Data)

```bash
php artisan make:seeder CategoriesSeeder
php artisan make:seeder BooksSeeder
php artisan make:seeder UsersSeeder
```

### 2. Create API Routes & Controllers

```bash
php artisan make:controller Api/BookController --api
php artisan make:controller Api/OrderController --api
php artisan make:controller Api/ReviewController --api
```

### 3. Create Requests (Validation)

```bash
php artisan make:request StoreBookRequest
php artisan make:request StoreOrderRequest
```

### 4. Create Resources (Response Formatting)

```bash
php artisan make:resource BookResource
php artisan make:resource OrderResource
```

---

## 🐛 Troubleshooting

### Error: "SQLSTATE[HY000] [2002] No connection could be made"

```bash
# MySQL not running
# Solution: Start MySQL service (XAMPP control panel or command)
```

### Error: "SQLSTATE[HY000] [1045] Access denied for user 'root'@'localhost'"

```bash
# Wrong password or username
# Solution: Check .env file DB_USERNAME and DB_PASSWORD
```

### Error: "No such table"

```bash
# Migration not run
# Solution: php artisan migrate
```

### Database already exists error

```bash
# Database already created, but migration trying to create again
# Solution: php artisan migrate:refresh (careful - deletes data)
```

---

## 📚 Documentation Files Created

1. **DATABASE_STRUCTURE.md**
    - Complete table specifications
    - All columns, types, constraints
    - Relasi details

2. **DATABASE_SETUP.md**
    - Step-by-step setup guide
    - Migration checklist
    - Tinker testing guide

3. **DATABASE_ARCHITECTURE.md**
    - ERD diagrams
    - Data flow diagrams
    - Scaling strategies
    - Query optimization

4. **IMPLEMENTATION_SUMMARY.md**
    - What was created
    - What needs to be done
    - Implementation checklist

---

## 💡 Pro Tips

1. **Always backup before migrate:refresh**

    ```bash
    mysqldump -u root brun_pedia > backup.sql
    ```

2. **Use Tinker for quick testing**

    ```bash
    php artisan tinker
    ```

3. **Check queries being executed**

    ```php
    DB::enableQueryLog();
    // ... your code ...
    dd(DB::getQueryLog());
    ```

4. **Lazy load prevention**

    ```php
    // BAD - N+1 query problem
    $users = User::all();
    foreach ($users as $user) {
        echo $user->orders()->count();
    }

    // GOOD - Load relationships
    $users = User::with('orders')->get();
    foreach ($users as $user) {
        echo $user->orders()->count();
    }
    ```

---

## 🏁 Summary

```
✅ 18 Migrations created/configured
✅ 11 Models with full relationships
✅ 11 Database tables
✅ Foreign keys enforced
✅ Unique constraints in place
✅ Ready for production
✅ Fully documented
✅ Best practices applied
```

---

## 📞 Support

If you encounter issues:

1. Check `.env` file settings
2. Verify MySQL is running
3. Check `DATABASE_SETUP.md` troubleshooting section
4. Review migration files in `database/migrations/`
5. Check model relationships in `app/Models/`

---

**Status**: ✅ READY TO USE  
**Last Updated**: April 5, 2026  
**Platform**: Brun Pedia E-Commerce
