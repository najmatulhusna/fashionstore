<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /* GET /api/products */
    public function index()
    {
        $products = Product::with('category')->get();

        return response()->json($products, 200);
    }

    /* POST /api/products */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
        ]);

        $product = Product::create($validated);

        return response()->json($product->load('category'), 201);
    }

    /* GET /api/products/{id} */
    public function show($id)
    {
        $product = Product::with('category')->find($id);

        if (!$product) {
            return response()->json(['message' => 'Product not found'], 404);
        }

        return response()->json($product, 200);
    }

    /* PUT /api/products/{id} */
    public function update(Request $request, $id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json(['message' => 'Product not found'], 404);
        }

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'price' => 'sometimes|required|numeric|min:0',
            'stock_quantity' => 'sometimes|required|integer|min:0',
            'category_id' => 'sometimes|required|exists:categories,id',
        ]);

        $product->update($validated);

        return response()->json($product->load('category'), 200);
    }

    /* DELETE /api/products/{id} */
    public function destroy($id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json(['message' => 'Product not found'], 404);
        }

        $product->delete();

        return response()->json(['message' => 'Product deleted successfully'], 200);
    }

    /* GET /api/products/search */
    public function search(Request $request)
    {
        $query = Product::with('category');

        if ($request->filled('name')) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $products = $query->get();

        return response()->json($products, 200);
    }

    /* POST /api/products/update-stock */
    public function updateStock(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity_sold' => 'required|integer|min:1',
        ]);

        $product = Product::find($validated['product_id']);

        // Pastikan stok tidak menjadi negatif setelah dikurangi
        if ($product->stock_quantity < $validated['quantity_sold']) {
            return response()->json([
                'message' => 'Stock is not enough for this transaction',
            ], 422);
        }

        $product->stock_quantity -= $validated['quantity_sold'];
        $product->save();

        return response()->json($product->load('category'), 200);
    }
}
