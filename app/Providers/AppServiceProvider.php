<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View; // Для передачі змінних у всі в'юшки
use Illuminate\Support\Facades\Auth; // Для перевірки юзера
use App\Models\Wishlist; // Наша модель обраного

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Використовуємо Bootstrap 5 для пагінації
        Paginator::useBootstrapFive();

        // Цей код виконується перед завантаженням будь-якої сторінки (*)
        View::composer('*', function ($view) {
            
            // 1. РАХУЄМО КОШИК (беремо з сесії)
            $cart = session()->get('cart', []);
            // Рахуємо загальну кількість штук (або просто кількість позицій count($cart))
            $cartCount = 0;
            foreach($cart as $item) {
                $cartCount += $item['quantity']; // Якщо хочеш рахувати суму всіх штук
                // Або просто: $cartCount = count($cart); // Якщо тільки кількість унікальних товарів
            }

            // 2. РАХУЄМО ОБРАНЕ (беремо з бази)
            $wishlistCount = 0;
            if (Auth::check()) {
                $wishlistCount = Wishlist::where('user_id', Auth::id())->count();
            }

            // Передаємо змінні у всі шаблони
            $view->with('cartCount', $cartCount)
                 ->with('wishlistCount', $wishlistCount);
        });
    }
}