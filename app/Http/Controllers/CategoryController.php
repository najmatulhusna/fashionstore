<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /* GET /api/categories */
    public function index()
    {
        $categories = Category::all();

        return response()->json($categories, 200);
    }

    /* POST /api/categories */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $category = Category::create($validated);

        return response()->json($category, 201);
    }
}
