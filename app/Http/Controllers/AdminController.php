<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\User;

class AdminController extends Controller
{
    public function index()
    {
        // Отримуємо статистику для карток
        $productsCount = Product::count();
        $categoriesCount = Category::count();
        $usersCount = User::count();

        // Отримуємо товари для таблиці
        $products = Product::with('category')->latest()->paginate(10);

        // Відкриваємо вигляд admin/index.blade.php
        return view('admin.index', compact('products', 'productsCount', 'categoriesCount', 'usersCount'));
    }
}