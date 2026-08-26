<?php

namespace App\Http\Controllers;

use App\Models\Product;

class InventoryController extends Controller
{
    /* GET /api/inventory/value */
    public function value()
    {
        $totalValue = Product::all()->sum(function ($product) {
            return $product->price * $product->stock_quantity;
        });

        return response()->json([
            'total_inventory_value' => $totalValue,
        ], 200);
    }
}
