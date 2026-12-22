<?php

namespace App\Http\Controllers;

use App\Enums\Category;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        return view('pages.categories.index', [
            'categories' => Category::cases(),
        ]);
    }

    public function show(Category $category): View
    {
        return view('pages.categories.show', [
            'category' => $category,
        ]);
    }
}
