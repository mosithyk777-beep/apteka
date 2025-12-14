<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Рахуємо кількість товарів в обраному
        $wishlistCount = $user->wishlist()->count();
        
        // Тут пізніше можна додати історію замовлень
        // $orders = $user->orders()->latest()->get(); 

        return view('profile.index', compact('user', 'wishlistCount'));
    }
}