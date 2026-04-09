# 🎓 Panduan Setup Awal Brun Pedia

Kita sudah membuat struktur database dan model untuk aplikasi toko buku online. Berikut adalah langkah-langkah untuk menjalankannya:

## 📋 Checklist Persiapan

### 1. **Jalankan Migration**

Buka terminal di folder project dan jalankan:

```bash
php artisan migrate
```

Migration akan membuat tabel-tabel berikut:

- `users` (diupdate dengan kolom `role`)
- `categories` (untuk kategori buku)
- `books` (untuk data buku)
- `cart_items` (untuk keranjang belanja)
- `orders` (untuk pesanan)
- `order_items` (untuk item dalam pesanan)

### 2. **Jalankan Seeder**

```bash
php artisan db:seed
```

Ini akan membuat:

- **User Admin**: email: `admin@bukupedia.com`, password: `password123`
- **User Biasa**: email: `user@example.com`, password: `password123`
- **6 Kategori Buku**: Fiksi, Non-Fiksi, Teknologi, Bisnis, Self-Help, Komik
- **10 Buku Dummy** dengan berbagai kategori dan harga

### 3. **Verifikasi Database**

Buka phpmyadmin atau database client favoritmu dan cek apakah semua tabel sudah terisi data.

---

## 📚 Struktur Model yang Sudah Dibuat

### **Category** (`app/Models/Category.php`)

```
Kolom: id, name, description
Relasi: hasMany(Book)
```

### **Book** (`app/Models/Book.php`)

```
Kolom: id, title, author, description, price, stock, isbn, cover_image, category_id
Relasi: belongsTo(Category), hasMany(CartItem), hasMany(OrderItem)
Scopes: byCategory(), search(), available()
```

### **User** (`app/Models/User.php`)

```
Kolom: id, name, email, password, role, ...
Relasi: hasMany(Order), hasMany(CartItem)
Helper: isAdmin(), isRegularUser()
```

### **CartItem** (`app/Models/CartItem.php`)

```
Kolom: id, user_id, book_id, quantity
Relasi: belongsTo(User), belongsTo(Book)
Accessor: getSubtotalAttribute() - hitung total item
```

### **Order** (`app/Models/Order.php`)

```
Kolom: id, user_id, total_price, status (pending/completed/cancelled), notes
Relasi: belongsTo(User), hasMany(OrderItem)
Scope: byStatus()
```

### **OrderItem** (`app/Models/OrderItem.php`)

```
Kolom: id, order_id, book_id, quantity, price_per_item
Relasi: belongsTo(Order), belongsTo(Book)
Accessor: getSubtotalAttribute()
```

---

## 🎯 Langkah Berikutnya (Roadmap)

Setelah memastikan migration dan seeder berhasil, kita akan membuat:

### **Fase 1: Halaman Katalog Buku**

- Controller: `BookController@index`
- Route: `GET /books`
- View: `books/index.blade.php`
- Tampilkan daftar buku dengan foto, judul, author, harga, tombol detail

### **Fase 2: Halaman Detail Buku**

- Controller: `BookController@show`
- Route: `GET /books/{id}`
- View: `books/show.blade.php`
- Tampilkan info lengkap + tombol "Tambah ke Keranjang"

### **Fase 3: Pencarian & Filter**

- Update `BookController@index` untuk handle search & filter
- Tambahkan form pencarian di halaman katalog

### **Fase 4: Halaman Keranjang**

- Controller: `CartController`
- Routes: CRUD untuk cart items
- View: `cart/index.blade.php`

### **Fase 5: Checkout & Order**

- Controller: `OrderController`
- Routes: checkout, store order
- View: `orders/checkout.blade.php`

### **Fase 6: Riwayat Pesanan**

- Controller: `OrderController@history`
- View: `orders/history.blade.php`

### **Fase 7: Admin Panel**

- Controller: `Admin/BookController` (CRUD)
- Views: admin book management

---

## 💡 Tips & Catatan

✅ **Sudah siap di database:**

- Structure tabel sudah benar
- Relasi foreign key terjaga
- Unique constraint untuk cart (user tidak bisa punya duplikat item)

⚠️ **Yang masih perlu diperhatikan:**

- Belum ada authentication UI (kita bisa setup Breeze nanti)
- Belum ada folder/controller untuk handling file upload (cover buku)
- Admin panel belum dibuat

🎨 **UI/CSS:**

- Kita bisa gunakan Tailwind CSS atau Bootstrap (sudah include di `resources/views/welcome.blade.php`)
- Fokus functionality dulu, styling bisa dipoles kemudian

---

## 🚀 Command Cepat

Kalau kamu perlu reset database dan mulai lagi:

```bash
php artisan migrate:reset    # Hapus semua tabel
php artisan migrate          # Jalankan migration lagi
php artisan db:seed          # Jalankan seeder lagi
```

Atau, untuk kombinasi:

```bash
php artisan migrate:refresh --seed
```

---

## 📞 Tanya Jawab

**Q: Gimana kalau mau tambah buku baru tanpa lewat seeder?**
A: Nanti kita buat admin panel untuk CRUD buku.

**Q: Apa bedanya CartItem dan OrderItem?**
A: CartItem adalah barang yang user masukkan ke keranjang (masih bisa diubah). OrderItem adalah barang yang sudah dibayar/dipesan (harganya di-snapshot).

**Q: Kenapa `price_per_item` di OrderItem?**
A: Supaya jika harga buku berubah, riwayat order tetap menunjukkan harga saat pembelian.

Siap untuk melanjutkan ke fase berikutnya? 🚀
