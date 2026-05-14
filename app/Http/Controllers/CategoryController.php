<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController
{
    public function index()
    {
        $categories = Category::where('is_active', true)
            ->withCount('products')
            ->get();

        return response()->json(['data' => $categories]);
    }

    public function show(Category $category)
    {
        return response()->json(['data' => $category]);
    }
}
