@extends('layout')

@section('content')

<style>
    :root {
        --app-green: #10b981;
        --text-dark: #1f2937;
    }

    .product-detail-card {
        border: none;
        border-radius: 20px;
        background: #fff;
        overflow: hidden;
        box-shadow: 0 0 20px rgba(0,0,0,0.05);
    }

    /* Ліва колонка - Фото */
    .img-wrapper-detail {
        background-color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px;
        height: 100%;
        min-height: 400px;
        position: relative;
    }

    .img-wrapper-detail img {
        max-width: 100%;
        max-height: 400px;
        object-fit: contain;
    }

    /* Права колонка - Інфо */
    .product-info {
        padding: 40px;
    }

    .category-label {
        color: #6b7280;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.85rem;
        letter-spacing: 1px;
        margin-bottom: 10px;
        display: block;
    }

    .product-title {
        font-size: 2.5rem;
        font-weight: 800;
        color: var(--text-dark);
        margin-bottom: 15px;
        line-height: 1.2;
    }

    .product-price {
        font-size: 2rem;
        font-weight: 700;
        color: var(--app-green);
        margin-bottom: 25px;
    }

    /* Стилі для інструкції (HTML з сідера) */
    .drug-instruction h4 { font-weight: 800; color: #333; margin-top: 20px; }
    .drug-instruction h6 { font-weight: 700; margin-top: 15px; margin-bottom: 10px; }
    .drug-instruction ul { padding-left: 20px; }
    .drug-instruction li { margin-bottom: 5px; }

    /* КНОПКИ */
    .btn-buy-lg {
        background-color: var(--app-green);
        color: #fff;
        border: none;
        padding: 12px 40px;
        font-size: 1.1rem;
        font-weight: 600;
        border-radius: 50px;
        transition: all 0.3s;
        box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
    }

    .btn-buy-lg:hover {
        background-color: #059669;
        color: #fff;
        transform: translateY(-2px);
    }

    /* Кнопка "В обране" (велика) */
    .btn-wishlist-lg {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background: #fff;
        border: 2px solid #fee2e2;
        color: #ef4444;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        transition: 0.2s;
        cursor: pointer;
    }
    .btn-wishlist-lg:hover {
        background: #fee2e2;
    }

    .btn-back {
        color: #6b7280;
        text-decoration: none;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        transition: color 0.2s;
    }
    .btn-back:hover { color: var(--app-green); }
</style>

<div class="container mt-4 mb-5">
    
    {{-- Навігація --}}
    <div class="mb-4">
        <a href="{{ route('products.index') }}" class="btn-back">
            <i class="bi bi-arrow-left me-2"></i> Повернутися до каталогу
        </a>
    </div>

    {{-- Картка товару --}}
    <div class="card product-detail-card">
        <div class="row g-0">
            
            {{-- ЛІВА ЧАСТИНА (ФОТО) --}}
            <div class="col-md-5 border-end">
                <div class="img-wrapper-detail">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                    @else
                        <div class="text-center text-muted opacity-25">
                            <i class="bi bi-capsule-pill" style="font-size: 8rem;"></i>
                            <p class="mt-3 fs-5">Фото відсутнє</p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- ПРАВА ЧАСТИНА (ІНФО + КНОПКИ) --}}
            <div class="col-md-7">
                <div class="product-info">
                    <span class="category-label">
                        <i class="bi bi-tag-fill me-1"></i> 
                        {{ $product->category ? $product->category->name : 'Без категорії' }}
                    </span>
                    
                    <h1 class="product-title">{{ $product->name }}</h1>
                    
                    <div class="product-price">
                        {{ number_format($product->price, 2) }} <span class="fs-5 text-muted fw-normal">грн</span>
                    </div>

                    {{-- КНОПКИ ДІЙ --}}
                    <div class="d-flex align-items-center gap-3 mb-4">
                        
                        {{-- 1. КУПИТИ (Працює через CartController) --}}
                        <a href="{{ route('cart.add', $product->id) }}" class="btn-buy-lg">
                            <i class="bi bi-cart-plus me-2"></i> В кошик
                        </a>

                        {{-- 2. В ОБРАНЕ (Працює через WishlistController) --}}
                        @auth
                            <form action="{{ route('wishlist.toggle', $product->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn-wishlist-lg shadow-sm" title="Додати в обране">
                                    @if(Auth::user()->wishlist->contains('product_id', $product->id))
                                        <i class="bi bi-heart-fill"></i>
                                    @else
                                        <i class="bi bi-heart"></i>
                                    @endif
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="btn-wishlist-lg shadow-sm" title="Увійдіть, щоб зберегти">
                                <i class="bi bi-heart"></i>
                            </a>
                        @endauth

                        {{-- 3. РЕДАГУВАТИ (Тільки Адмін) --}}
                        @if(Auth::check() && Auth::user()->is_admin)
                            <a href="{{ route('products.edit', $product->id) }}" class="btn btn-outline-warning rounded-pill px-4 fw-bold ms-auto">
                                <i class="bi bi-pencil-square me-2"></i> Редагувати
                            </a>
                        @endif
                    </div>

                    <hr class="my-4 opacity-10">

                    <div class="product-description">
                        {!! $product->description !!}
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

@endsection