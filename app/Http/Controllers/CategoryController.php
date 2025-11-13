<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Contracts\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = Category::query()->withCount('products')->get();

        return view('categories.index', compact('categories'));
    }

    public function show(Category $category): View
    {
        $category->load('products.images');

        return view('categories.show', compact('category'));
    }
}
