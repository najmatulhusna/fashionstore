<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>API Documentation - Fashion Store</title>
</head>
<body>
    <nav>
        <a href="/">Fashion Store</a>
        <a href="/admin">Admin</a>
        <a href="/apidocs">API Docs</a>
    </nav>

    <main>
        <h1>API Documentation</h1>
        <p>Base URL: <code>http://127.0.0.1:8000/api</code></p>

        <section>
            <h2>Categories</h2>

            <div>
                <p><strong>POST</strong> /api/categories</p>
                <p>Tambah kategori baru.</p>
                <h4>Request Body:</h4>
                <pre>{ "name": "Tops" }</pre>
                <h4>Response (201 Created):</h4>
                <pre>{ "id": 1, "name": "Tops", "created_at": "...", "updated_at": "..." }</pre>
            </div>

            <div>
                <p><strong>GET</strong> /api/categories</p>
                <p>Ambil semua kategori.</p>
                <h4>Response (200 OK):</h4>
                <pre>[
  { "id": 1, "name": "Tops", ... },
  { "id": 2, "name": "Bottoms", ... }
]</pre>
            </div>
        </section>

        <section>
            <h2>Products</h2>

            <div>
                <p><strong>POST</strong> /api/products</p>
                <p>Tambah produk baru.</p>
                <h4>Request Body:</h4>
                <pre>{
  "name": "Basic T-Shirt",
  "price": 89000,
  "stock_quantity": 100,
  "category_id": 1
}</pre>
                <h4>Response (201 Created):</h4>
                <pre>{
  "id": 1,
  "name": "Basic T-Shirt",
  "price": "89000.00",
  "stock_quantity": 100,
  "category_id": 1,
  "category": { "id": 1, "name": "Tops" }
}</pre>
            </div>

            <div>
                <p><strong>GET</strong> /api/products</p>
                <p>Ambil semua produk.</p>
                <h4>Response (200 OK):</h4>
                <pre>[
  { "id": 1, "name": "Basic T-Shirt", "category": { ... } },
  { "id": 2, "name": "Oversized Shirt", "category": { ... } }
]</pre>
            </div>

            <div>
                <p><strong>GET</strong> /api/products/{id}</p>
                <p>Ambil detail produk berdasarkan ID.</p>
                <h4>Response (200 OK):</h4>
                <pre>{ "id": 1, "name": "Basic T-Shirt", "price": "89000.00", ... }</pre>
                <h4>Error (404):</h4>
                <pre>{ "message": "Product not found" }</pre>
            </div>

            <div>
                <p><strong>PUT</strong> /api/products/{id}</p>
                <p>Update produk berdasarkan ID.</p>
                <h4>Request Body:</h4>
                <pre>{ "name": "Basic T-Shirt Updated", "price": 79000 }</pre>
                <h4>Response (200 OK):</h4>
                <pre>{ "id": 1, "name": "Basic T-Shirt Updated", ... }</pre>
            </div>

            <div>
                <p><strong>DELETE</strong> /api/products/{id}</p>
                <p>Hapus produk berdasarkan ID.</p>
                <h4>Response (200 OK):</h4>
                <pre>{ "message": "Product deleted successfully" }</pre>
            </div>
        </section>

        <section>
            <h2>Search &amp; Filter</h2>

            <div>
                <p><strong>GET</strong> /api/products/search?name={nama}&amp;category_id={id}</p>
                <p>Cari produk berdasarkan nama dan/atau filter berdasarkan kategori.</p>
                <h4>Contoh:</h4>
                <pre>GET /api/products/search?name=shirt
GET /api/products/search?category_id=1
GET /api/products/search?name=shirt&amp;category_id=1</pre>
                <h4>Response (200 OK):</h4>
                <pre>[
  { "id": 2, "name": "Oversized Shirt", "category": { "name": "Tops" } }
]</pre>
            </div>
        </section>

        <section>
            <h2>Stock Update</h2>

            <div>
                <p><strong>POST</strong> /api/products/update-stock</p>
                <p>Update stok produk setelah transaksi.</p>
                <h4>Request Body:</h4>
                <pre>{
  "product_id": 1,
  "quantity_sold": 5
}</pre>
                <h4>Response (200 OK):</h4>
                <pre>{ "id": 1, "name": "Basic T-Shirt", "stock_quantity": 95, ... }</pre>
                <h4>Error (422):</h4>
                <pre>{ "message": "Stock is not enough for this transaction" }</pre>
            </div>
        </section>

        <section>
            <h2>Inventory Value</h2>

            <div>
                <p><strong>GET</strong> /api/inventory/value</p>
                <p>Menghitung total nilai inventaris (price x stock_quantity, dijumlahkan).</p>
                <h4>Response (200 OK):</h4>
                <pre>{ "total_inventory_value": 15000000 }</pre>
            </div>
        </section>

        <section>
            <h2>Validation Errors</h2>

            <div>
                <h4>Error Response (422 Unprocessable Entity):</h4>
                <pre>{
  "message": "Validation failed",
  "errors": {
    "name": ["The name field is required."],
    "price": ["The price field is required."]
  }
}</pre>
            </div>
        </section>

        <section>
            <h2>Testing dengan Postman</h2>
            <ol>
                <li>Import file <code>postman/Fashion-Store-Inventory-API.postman_collection.json</code> ke Postman</li>
                <li>Jalankan <code>php artisan serve</code></li>
                <li>Set variable <code>base_url</code> ke <code>http://127.0.0.1:8000/api</code></li>
                <li>Klik <strong>Send</strong> pada setiap request</li>
            </ol>
        </section>
    </main>

    <footer>
        <p>Fashion Store Inventory API &copy; 2026 | Technical Test Backend Developer</p>
    </footer>
</body>
</html>
