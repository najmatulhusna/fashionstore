<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class WebController extends Controller
{
    /* Halaman utama = User Panel (belanja) */
    public function index()
    {
        $products = Product::with('category')->get();
        $categories = Category::all();

        return view('user', compact('products', 'categories'));
    }

    /* Admin panel - dashboard untuk admin mengelola data. */
    public function admin()
    {
        $products = Product::with('category')->get();
        $categories = Category::all();

        $totalProducts = $products->count();
        $totalCategories = $categories->count();
        $totalStock = $products->sum('stock_quantity');
        $totalInventoryValue = Product::all()->sum(function ($product) {
            return $product->price * $product->stock_quantity;
        });

        return view('admin', compact('products', 'categories', 'totalProducts', 'totalCategories', 'totalStock', 'totalInventoryValue'));
    }

    /* API Documentation page */
    public function docs()
    {
        return view('docs');
    }

    // ==================== ADMIN ACTIONS ====================

    public function storeProduct(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
        ]);

        Product::create($request->only('name', 'price', 'stock_quantity', 'category_id'));

        return redirect('/admin')->with('success', 'Produk berhasil ditambahkan!');
    }

    public function updateProduct(Request $request, $id)
    {
        $product = Product::find($id);
        if (!$product) {
            return redirect('/admin')->with('error', 'Produk tidak ditemukan!');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
        ]);

        $product->update($request->only('name', 'price', 'stock_quantity', 'category_id'));

        return redirect('/admin')->with('success', 'Produk berhasil diupdate!');
    }

    public function destroyProduct($id)
    {
        $product = Product::find($id);
        if ($product) {
            $product->delete();
        }

        return redirect('/admin')->with('success', 'Produk berhasil dihapus!');
    }

    public function storeCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Category::create($request->only('name'));

        return redirect('/admin')->with('success', 'Kategori berhasil ditambahkan!');
    }

    public function destroyCategory($id)
    {
        $category = Category::find($id);
        if ($category) {
            $category->delete();
        }

        return redirect('/admin')->with('success', 'Kategori berhasil dihapus!');
    }

    public function updateStock(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'stock_quantity' => 'required|integer|min:0',
        ]);

        $product = Product::find($request->product_id);
        $product->stock_quantity = $request->stock_quantity;
        $product->save();

        return redirect('/admin')->with('success', 'Stok berhasil diupdate!');
    }
}
