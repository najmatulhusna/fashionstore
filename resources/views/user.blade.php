<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fashion Store</title>
</head>
<body>
    <header>
        <h1>Fashion Store</h1>
        <p>Koleksi fashion terbaru dengan kualitas terbaik</p>
    </header>

    <main>
        <section>
            <h2>Produk Kami</h2>
            <form action="/" method="GET">
                <input type="text" name="search" placeholder="Cari produk..." value="{{ request('search') }}">
                <button type="submit">Cari</button>
            </form>

            <div>
                <a href="/">Semua</a>
                @foreach($categories as $category)
                    <a href="/?category={{ $category->id }}">{{ $category->name }}</a>
                @endforeach
            </div>

            <div>
                @php
                    $filteredProducts = $products;

                    if(request('search')) {
                        $filteredProducts = $filteredProducts->filter(function($p) {
                            return str_contains(strtolower($p->name), strtolower(request('search')));
                        });
                    }

                    if(request('category')) {
                        $filteredProducts = $filteredProducts->where('category_id', request('category'));
                    }
                @endphp

                @forelse($filteredProducts as $product)
                    <div>
                        <p>{{ $product->name }}</p>
                        <p>Kategori: {{ $product->category->name }}</p>
                        <p>Harga: Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                        @if($product->stock_quantity > 0)
                            <p>Stok: {{ $product->stock_quantity }}</p>
                        @else
                            <p>Stok habis</p>
                        @endif
                        <hr>
                    </div>
                @empty
                    <p>Tidak ada produk yang ditemukan.</p>
                    <a href="/">Lihat Semua Produk</a>
                @endforelse
            </div>
        </section>
    </main>

    <footer>
        <p>Fashion Store Inventory API &copy; 2026 | Technical Test Backend Developer</p>
    </footer>
</body>
</html>
