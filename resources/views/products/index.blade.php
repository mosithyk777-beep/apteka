@extends('layout')

@section('content')

<style>
    /* Налаштування кольорів */
    :root {
        --card-border: #e5e7eb;
        --text-dark: #1f2937;
        --accent-green: #10b981;
    }

    /* Заголовок розділу */
    .section-title {
        border-left: 5px solid var(--accent-green);
        padding-left: 15px;
        color: var(--text-dark);
        font-weight: 800;
    }

    /* --- СТИЛІ КАРТКИ --- */
    .product-card {
        background: #fff;
        border: 1px solid var(--card-border);
        border-radius: 16px;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        height: 100%;
    }

    .product-card:hover {
        border-color: var(--accent-green);
        box-shadow: 0 10px 25px rgba(16, 185, 129, 0.15);
        transform: translateY(-5px);
    }

    /* Зображення */
    .img-container {
        height: 220px;
        padding: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #fff;
        position: relative;
    }
    
    .img-container img {
        max-height: 100%;
        max-width: 100%;
        object-fit: contain;
        transition: transform 0.3s;
    }

    .product-card:hover .img-container img {
        transform: scale(1.05);
    }

    /* Бейдж категорії */
    .custom-badge {
        position: absolute;
        top: 15px;
        left: 0;
        background: var(--text-dark);
        color: #fff;
        padding: 4px 12px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        border-top-right-radius: 20px;
        border-bottom-right-radius: 20px;
        z-index: 2;
    }

    /* Сердечко (Кнопка) */
    .btn-wishlist {
        position: absolute;
        top: 15px;
        right: 15px;
        width: 35px;
        height: 35px;
        border-radius: 50%;
        background: #fff;
        border: 1px solid #f3f4f6;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #dc3545;
        transition: 0.2s;
        z-index: 3;
        cursor: pointer;
        padding: 0; /* Важливо для форми */
    }
    .btn-wishlist:hover {
        background: #dc3545;
        color: #fff;
    }

    /* Кнопки дій (низ картки) */
    .action-btn {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        border: none;
        transition: all 0.3s ease;
        z-index: 3;
        position: relative;
        text-decoration: none;
    }

    /* --- КОШИК (Варіант 2: Чорний -> Зелений) --- */
    .btn-cart {
        background: var(--text-dark);
        color: #fff;
    }
    .btn-cart:hover {
        background: var(--accent-green);
        color: #fff;
        transform: rotate(15deg);
    }

    /* Кнопка редагування (Адмін) */
    .btn-edit {
        background: #fff7ed;
        color: #d97706;
        margin-right: 5px;
    }
    .btn-edit:hover {
        background: #d97706;
        color: #fff;
    }

    /* Кнопка "Додати товар" (Адмін) */
    .btn-add-new {
        background-color: var(--text-dark);
        color: #fff;
        border: none;
        transition: 0.3s;
    }
    .btn-add-new:hover {
        background-color: var(--accent-green);
        color: #fff;
    }

    /* Ціна */
    .price {
        color: var(--accent-green);
        font-size: 1.4rem;
        font-weight: 800;
    }

    /* Розтягування посилання */
    .stretched-link::after {
        position: absolute;
        top: 0;
        right: 0;
        bottom: 0;
        left: 0;
        z-index: 1;
        content: "";
    }
</style>

<div class="row mt-4 mb-5 align-items-center">
    <div class="col-md-8">
        <h2 class="section-title">Каталог товарів</h2>
        <p class="text-muted ms-3 mb-0">Знайдіть необхідні ліки за найкращою ціною</p>
    </div>
    <div class="col-md-4 text-md-end mt-3 mt-md-0">
        {{-- ТІЛЬКИ АДМІН БАЧИТЬ ЦЮ КНОПКУ --}}
        @if(Auth::check() && Auth::user()->is_admin)
            <a class="btn btn-add-new rounded-pill px-4 py-2 shadow-sm" href="{{ route('products.create') }}"> 
                <i class="bi bi-plus-circle me-2"></i>Додати товар
            </a>
        @endif
    </div>
</div>

{{-- ПОВІДОМЛЕННЯ ПРО УСПІХ (Кошик/Обране) --}}
@if ($message = Session::get('success'))
    <div class="alert alert-success border-0 shadow-sm rounded-3 mb-4" style="background-color: #d1fae5; color: #065f46;">
        <i class="bi bi-check-circle-fill me-2"></i> {{ $message }}
    </div>
@endif

<div class="card mb-5 border-0 shadow-sm rounded-4 bg-white">
    <div class="card-body p-4">
        <form action="{{ route('products.index') }}" method="GET" class="row g-3">
            <input type="hidden" name="search" value="{{ request('search') }}">

            <div class="col-md-3">
                <label class="form-label small fw-bold text-muted">КАТЕГОРІЯ</label>
                <select name="category_id" class="form-select bg-light border-0">
                    <option value="">Всі категорії</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-bold text-muted">ЦІНА ВІД</label>
                <input type="number" name="min_price" class="form-control bg-light border-0" placeholder="0" value="{{ request('min_price') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-bold text-muted">ЦІНА ДО</label>
                <input type="number" name="max_price" class="form-control bg-light border-0" placeholder="1000" value="{{ request('max_price') }}">
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button type="submit" class="btn w-100 fw-bold text-white shadow-sm" style="background-color: var(--accent-green);">
                    Застосувати
                </button>
            </div>
        </form>
    </div>
</div>

<div class="row">
    @foreach ($products as $product)
    <div class="col-md-4 mb-4">
        <div class="card product-card h-100">
            
            <div class="img-container">
                <span class="custom-badge">
                    {{ $product->category ? $product->category->name : 'Аптека' }}
                </span>
                
                {{-- ЛОГІКА СЕРДЕЧКА (ОБРАНЕ) --}}
                @auth
                    <form action="{{ route('wishlist.toggle', $product->id) }}" method="POST" class="position-absolute" style="top: 15px; right: 15px; z-index: 3;">
                        @csrf
                        <button type="submit" class="btn-wishlist shadow-sm" title="В обране">
                            {{-- Якщо товар вже в обраному - зафарбоване серце --}}
                            @if(Auth::user()->wishlist->contains('product_id', $product->id))
                                <i class="bi bi-heart-fill text-danger"></i>
                            @else
                                <i class="bi bi-heart text-danger"></i>
                            @endif
                        </button>
                    </form>
                @else
                    {{-- Якщо гість - посилання на вхід --}}
                    <a href="{{ route('login') }}" class="btn-wishlist shadow-sm" style="text-decoration: none;" title="Увійдіть, щоб додати">
                        <i class="bi bi-heart text-danger"></i>
                    </a>
                @endauth

                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                @else
                    <div class="text-center text-muted opacity-25">
                        <i class="bi bi-capsule-pill" style="font-size: 4rem;"></i>
                        <p class="small m-0">Немає фото</p>
                    </div>
                @endif
            </div>

            <div class="card-body pt-0 d-flex flex-column">
                <h5 class="card-title fw-bold mt-3">
                    <a href="{{ route('products.show', $product->id) }}" class="text-decoration-none text-dark stretched-link">
                        {{ $product->name }}
                    </a>
                </h5>
                
                {{-- Очищення опису від HTML тегів --}}
                <p class="text-muted small text-truncate" style="min-height: 20px;">
                    {{ Str::limit(strip_tags($product->description), 90) }}
                </p>
                
                <div class="mt-auto d-flex justify-content-between align-items-center border-top pt-3">
                    <div class="price">
                        {{ number_format($product->price, 0) }} <span style="font-size: 0.8rem; color: #6b7280;">грн</span>
                    </div>
                    
                    <div class="d-flex align-items-center gap-2">
                        {{-- КНОПКА РЕДАГУВАННЯ (ТІЛЬКИ АДМІН) --}}
                        @if(Auth::check() && Auth::user()->is_admin)
                            <a href="{{ route('products.edit', $product->id) }}" class="action-btn btn-edit shadow-sm" title="Редагувати">
                                <i class="bi bi-pencil-fill"></i>
                            </a>
                        @endif

                        {{-- КНОПКА КОШИКА (ДЛЯ ВСІХ) --}}
                        <a href="{{ route('cart.add', $product->id) }}" class="action-btn btn-cart shadow-sm d-flex align-items-center justify-content-center" title="В кошик">
                            <i class="bi bi-cart3 fs-5"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="d-flex justify-content-center mt-5 mb-5">
    {{ $products->links('pagination::bootstrap-5') }}
</div>

@endsection