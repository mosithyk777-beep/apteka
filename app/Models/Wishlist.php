<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wishlist extends Model
{
    use HasFactory;

    // ОСЬ ЦЬОГО НЕ ВИСТАЧАЛО: Дозволяємо запис у ці поля
    protected $fillable = [
        'user_id', 
        'product_id'
    ];

    // Зв'язок: Запис в обраному належить конкретному товару
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // Зв'язок: Запис в обраному належить користувачу
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}