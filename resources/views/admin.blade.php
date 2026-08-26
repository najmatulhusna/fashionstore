<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Fashion Store</title>
</head>
<body>
    <nav>
        <a href="/">Fashion Store</a>
        <a href="/admin">Admin</a>
    </nav>

    <main>
        <h1>Admin Dashboard</h1>
        <p>Kelola produk, kategori, dan stok</p>

        @if(session('success'))
            <div>{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div>{{ session('error') }}</div>
        @endif

        <div>
            <h3>{{ $totalProducts }}</h3>
            <p>Total Produk</p>
        </div>
        <div>
            <h3>{{ $totalCategories }}</h3>
            <p>Total Kategori</p>
        </div>
        <div>
            <h3>{{ number_format($totalStock) }}</h3>
            <p>Total Stok</p>
        </div>
        <div>
            <h3>Rp {{ number_format($totalInventoryValue, 0, ',', '.') }}</h3>
            <p>Nilai Inventaris</p>
        </div>

        <div>
            <h2>Tambah Produk</h2>
            <form action="/admin/products" method="POST">
                @csrf
                <div>
                    <label>Nama Produk</label>
                    <input type="text" name="name" required placeholder="Contoh: Basic T-Shirt">
                    @error('name') <span>{{ $message }}</span> @enderror
                </div>
                <div>
                    <label>Harga (Rp)</label>
                    <input type="number" name="price" required min="0" placeholder="Contoh: 89000">
                    @error('price') <span>{{ $message }}</span> @enderror
                </div>
                <div>
                    <label>Stok</label>
                    <input type="number" name="stock_quantity" required min="0" placeholder="Contoh: 100">
                    @error('stock_quantity') <span>{{ $message }}</span> @enderror
                </div>
                <div>
                    <label>Kategori</label>
                    <select name="category_id" required>
                        <option value="">Pilih Kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id') <span>{{ $message }}</span> @enderror
                </div>
                <button type="submit">Tambah Produk</button>
            </form>
        </div>

        <div>
            <h2>Tambah Kategori</h2>
            <form action="/admin/categories" method="POST">
                @csrf
                <div>
                    <label>Nama Kategori</label>
                    <input type="text" name="name" required placeholder="Contoh: Tops">
                    @error('name') <span>{{ $message }}</span> @enderror
                </div>
                <button type="submit">Tambah Kategori</button>
            </form>

            <h2>Update Stok</h2>
            <form action="/admin/update-stock" method="POST">
                @csrf
                <div>
                    <label>Produk</label>
                    <select name="product_id" required>
                        <option value="">Pilih Produk</option>
                        @foreach($products as $product)
                            <option value="{{ $product->id }}">{{ $product->name }} (Stok: {{ $product->stock_quantity }})</option>
                        @endforeach
                    </select>
                    @error('product_id') <span>{{ $message }}</span> @enderror
                </div>
                <div>
                    <label>Stok Baru</label>
                    <input type="number" name="stock_quantity" required min="0" placeholder="Jumlah stok baru">
                    @error('stock_quantity') <span>{{ $message }}</span> @enderror
                </div>
                <button type="submit">Update Stok</button>
            </form>
        </div>

        <section>
            <h2>Daftar Kategori</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Kategori</th>
                        <th>Jumlah Produk</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $category)
                        <tr>
                            <td>{{ $category->id }}</td>
                            <td>{{ $category->name }}</td>
                            <td>{{ $category->products->count() }}</td>
                            <td>
                                <form action="/admin/categories/{{ $category->id }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin hapus kategori ini? Produk di kategori ini juga akan dihapus.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">Belum ada kategori</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </section>

        <section>
            <h2>Daftar Produk</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Kategori</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                        <tr>
                            <td>{{ $product->id }}</td>
                            <td>{{ $product->name }}</td>
                            <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                            <td>
                                @if($product->stock_quantity <= 10)
                                    <span>{{ $product->stock_quantity }}</span>
                                @else
                                    {{ $product->stock_quantity }}
                                @endif
                            </td>
                            <td>{{ $product->category->name }}</td>
                            <td>
                                <button onclick="editProduct({{ $product->id }}, '{{ $product->name }}', {{ $product->price }}, {{ $product->stock_quantity }}, {{ $product->category_id }})">Edit</button>
                                <form action="/admin/products/{{ $product->id }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin hapus produk ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">Belum ada produk</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    </main>

    <div id="editModal" style="display:none;">
        <div>
            <div>
                <h2>Edit Produk</h2>
                <span onclick="closeModal()">&times;</span>
            </div>
            <form id="editForm" method="POST">
                @csrf
                @method('PUT')
                <div>
                    <label>Nama Produk</label>
                    <input type="text" name="name" id="edit_name" required>
                </div>
                <div>
                    <label>Harga (Rp)</label>
                    <input type="number" name="price" id="edit_price" required min="0">
                </div>
                <div>
                    <label>Stok</label>
                    <input type="number" name="stock_quantity" id="edit_stock" required min="0">
                </div>
                <div>
                    <label>Kategori</label>
                    <select name="category_id" id="edit_category" required>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit">Simpan Perubahan</button>
            </form>
        </div>
    </div>

    <footer>
        <p>Fashion Store Inventory API &copy; 2026 | Admin Panel</p>
    </footer>

    <script>
        function editProduct(id, name, price, stock, categoryId) {
            document.getElementById('editForm').action = '/admin/products/' + id;
            document.getElementById('edit_name').value = name;
            document.getElementById('edit_price').value = price;
            document.getElementById('edit_stock').value = stock;
            document.getElementById('edit_category').value = categoryId;
            document.getElementById('editModal').style.display = 'block';
        }

        function closeModal() {
            document.getElementById('editModal').style.display = 'none';
        }

        window.onclick = function(e) {
            if (e.target == document.getElementById('editModal')) {
                closeModal();
            }
        }
    </script>
</body>
</html>
