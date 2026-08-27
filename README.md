# Fashion Store Inventory API

## Deskripsi Projek

Project ini adalah **RESTful API** untuk mengelola inventory sebuah toko fashion online (Fashion Store). API ini memungkinkan admin untuk:

- Mengelola data produk (tambah, lihat, ubah, hapus)
- Mengelola data kategori produk
- Mencari/filter produk berdasarkan nama atau kategori
- Mengupdate stok produk setelah ada transaksi
- Menghitung total nilai seluruh inventaris

Project ini menyediakan halaman web:
- **Halaman Utama** (`/`) - Tampilan toko online dengan pencarian dan filter kategori
- **Admin Panel** (`/admin`) - Dashboard untuk mengelola produk, kategori, dan stok
- **API Documentation** (`/docs`) - Dokumentasi lengkap seluruh endpoint API

## Teknologi

- PHP
- Laravel
- MySQL
- Postman (testing & dokumentasi API)

## Fitur

- Product CRUD (Create, Read, Update, Delete)
- Category management (create & list)
- Product search & filter by category
- Stock update setelah transaksi (dengan validasi stok tidak boleh negatif)
- Perhitungan total nilai inventaris
- Admin panel dengan statistik dan CRUD
- Halaman toko online dengan pencarian dan filter

## Install

### 1. Clone repository

```bash
git clone <url-repository>
cd fashion-store-inventory
```

### 2. Install dependencies

```bash
composer install
```

### 3. Konfigurasi environment

```bash
cp .env.example .env
php artisan key:generate
```

Buka file `.env`, sesuaikan koneksi database MySQL:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=fashion_store_inventory
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Buat database

Buat database MySQL dengan nama `fashion_store_inventory` menggunakan phpMyAdmin, MySQL Workbench, atau command line.

### 5. Migration & Seeder

```bash
php artisan migrate
php artisan db:seed
```

### 6. Jalankan server

```bash
php artisan serve
```

Server akan berjalan di `http://127.0.0.1:8000`.

## Halaman Web

 `http://127.0.0.1:8000/` | Halaman utama toko (user) 
 `http://127.0.0.1:8000/admin` | Admin panel 
 `http://127.0.0.1:8000/apidocs` | API documentation 


### Endpoints

| Method | Endpoint | Deskripsi |
|--------|----------|-----------|
| POST | `/api/products` | Tambah produk baru |
| GET | `/api/products` | Ambil semua produk |
| GET | `/api/products/{id}` | Ambil detail produk |
| PUT | `/api/products/{id}` | Update produk |
| DELETE | `/api/products/{id}` | Hapus produk |
| POST | `/api/categories` | Tambah kategori baru |
| GET | `/api/categories` | Ambil semua kategori |
| GET | `/api/products/search` | Cari/filter produk |
| POST | `/api/products/update-stock` | Update stok |
| GET | `/api/inventory/value` | Hitung total nilai inventaris |

### Contoh Request & Response

**POST /api/products**

```json
// Request
{
  "name": "Basic T-Shirt",
  "price": 89000,
  "stock_quantity": 100,
  "category_id": 1
}

// Response - 201 Created
{
  "id": 1,
  "name": "Basic T-Shirt",
  "price": "89000.00",
  "stock_quantity": 100,
  "category_id": 1,
  "category": { "id": 1, "name": "Tops" }
}
```

**POST /api/products/update-stock**

```json
// Request
{
  "product_id": 1,
  "quantity_sold": 5
}

// Response - 200 OK
{
  "id": 1,
  "name": "Basic T-Shirt",
  "stock_quantity": 95,
  "category": { "id": 1, "name": "Tops" }
}
```

**GET /api/inventory/value**

```json
{
  "total_inventory_value": 81485000
}
```

### Error Response

**404 - Data tidak ditemukan**

```json
{
  "message": "Product not found"
}
```

**422 - Validation error**

```json
{
  "message": "Validation failed",
  "errors": {
    "name": ["The name field is required."]
  }
}
```

## Postman

1. Buka Postman
2. Klik **Import** -> pilih file `postman/Fashion-Store-Inventory-API.postman_collection.json`
3. Variable `base_url` sudah diset ke `http://127.0.0.1:8000/apidocs`
4. Jalankan `php artisan serve` terlebih dahulu
5. Klik **Send** pada tiap request

## Struktur Project

```
fashionstore/
├── app/
│   └── Http/
│       └── Controllers/
│           ├── ProductController.php
│           ├── CategoryController.php
│           ├── InventoryController.php
│           └── WebController.php
│   └── Models/
│       ├── Product.php
│       └── Category.php
├── database/
│   ├── migrations/
│   │   ├── 2024_01_01_000001_create_categories_table.php
│   │   └── 2024_01_01_000002_create_products_table.php
│   └── seeders/
│       ├── CategorySeeder.php
│       ├── ProductSeeder.php
│       └── DatabaseSeeder.php
├── public/
│   └── css/
│       └── style.css
├── resources/
│   └── views/
│       ├── admin.blade.php
│       ├── user.blade.php
│       └── docs.blade.php
├── routes/
│   ├── api.php
│   └── web.php
├── bootstrap/
│   └── app.php
├── postman/
│   └── Fashion-Store-Inventory-API.postman_collection.json
└── README.md
```

## Link Video Demonstrasi
https://drive.google.com/file/d/1RwAq3P7pn0wz4aqaySGR8dzX-6uGEZ9z/view?usp=sharing
