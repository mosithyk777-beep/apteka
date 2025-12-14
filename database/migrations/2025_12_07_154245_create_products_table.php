<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up(): void
{
    Schema::create('products', function (Blueprint $table) {
        $table->id();
        $table->string('name');             // Назва ліків
        $table->text('description');        // Опис (інструкція)
        $table->decimal('price', 8, 2);     // Ціна (наприклад 150.50)
        $table->string('image')->nullable();// Фото упаковки (може не бути)
        
        // Це зв'язок з категорією (Foreign Key)
        $table->foreignId('category_id')->constrained()->onDelete('cascade');
        
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
