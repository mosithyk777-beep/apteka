<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
public function index(Request $request)
    {
        // Починаємо запит до бази
        $query = Product::with('category');

        // 1. Пошук за назвою або описом
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('name', 'like', '%' . $searchTerm . '%')
                  ->orWhere('description', 'like', '%' . $searchTerm . '%');
            });
        }

        // 2. Фільтр за категорією
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // 3. Фільтр за ціною (від/до)
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        // Отримуємо результати
        $products = $query->latest()->paginate(6)->withQueryString(); // withQueryString зберігає фільтри при переході на сторінку 2
        
        // Отримуємо список категорій для випадаючого списку
        $categories = Category::all();

        return view('products.index', compact('products', 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
public function create()
    {
        // Нам потрібні категорії для випадаючого списку у формі
        $categories = Category::all();
        return view('products.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
// Зберегти новий товар
    public function store(Request $request)
    {
        // 1. Валідація (перевірка даних)
        $request->validate([
            'name' => 'required',
            'category_id' => 'required',
            'price' => 'required|numeric',
            'description' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048', // Перевірка картинки
        ]);

        // 2. Підготовка даних
        $input = $request->all();

        // 3. Завантаження картинки (якщо є)
        if ($image = $request->file('image')) {
            $destinationPath = 'products/'; // Папка, куди зберігаємо (всередині storage/app/public)
            
            // Створюємо унікальне ім'я файлу: час + оригінальна назва
            $profileImage = date('YmdHis') . "." . $image->getClientOriginalExtension();
            
            // Зберігаємо файл у папку 'public/products'
            $image->storeAs('public/products', $profileImage);
            
            // В базу записуємо шлях 'products/назва_файлу'
            $input['image'] = "$profileImage"; // Увага: тут ми трохи схитрували для простоти. 
            // Правильніше зберігати повний шлях, але для нашого коду виводу (asset('storage/' . $product->image))
            // нам треба зберегти так, щоб потім шлях був коректним.
            // Давай зробимо простіше і надійніше:
             $input['image'] = 'products/' . $profileImage;
        }

        // 4. Створення запису в базі
        Product::create($input);

        // 5. Повернення на головну з повідомленням
        return redirect()->route('products.index')
                        ->with('success', 'Товар успішно створено.');
    }

    /**
     * Display the specified resource.
     */
public function show(Product $product)
    {
        // Laravel автоматично знайде товар по ID завдяки (Product $product)
        return view('products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
public function edit(Product $product)
    {
        $categories = Category::all();
        return view('products.edit', compact('product', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required',
            'category_id' => 'required',
            'price' => 'required|numeric',
            'description' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $input = $request->all();

        // Якщо завантажили нову картинку
        if ($image = $request->file('image')) {
            $destinationPath = 'products/';
            $profileImage = date('YmdHis') . "." . $image->getClientOriginalExtension();
            $image->storeAs('public/products', $profileImage);
            $input['image'] = 'products/' . $profileImage;
        } else {
            // Якщо картинку не міняли, залишаємо стару
            unset($input['image']);
        }

        $product->update($input);

        return redirect()->route('products.index')
                        ->with('success', 'Товар успішно оновлено');
    }

    /**
     * Remove the specified resource from storage.
     */
public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('products.index')
                        ->with('success', 'Товар видалено');
    }
}
