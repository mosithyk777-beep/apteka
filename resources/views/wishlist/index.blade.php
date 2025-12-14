@extends('layout')

@section('content')

<style>
    /* Ті ж стилі, що і в каталозі, для єдиного дизайну */
    :root {
        --card-border: #e5e7eb;
        --text-dark: #1f2937;
        --accent-green: #10b981;
    }

    .section-title {
        border-left: 5px solid var(--accent-green);
        padding-left: 15px;
        color: var(--text-dark);
        font-weight: 800;
    }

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

    /* Кнопка видалення (хрестик) */
    .btn-remove-wish {
        position: absolute;
        top: 10px;
        right: 10px;
        width: 35px;
        height: 35px;
        border-radius: 50%;
        background: #fff;
        border: 1px solid #fee2e2;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ef4444;
        transition: 0.2s;
        z-index: 3;
        cursor: pointer;
        padding: 0;
    }
    .btn-remove-wish:hover {
        background: #ef4444;
        color: #fff;
        border-color: #ef4444;
    }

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

    .btn-cart {
        background: var(--text-dark);
        color: #fff;
    }
    .btn-cart:hover {
        background: var(--accent-green);
        color: #fff;
        transform: rotate(15deg);
    }

    .price {
        color: var(--accent-green);
        font-size: 1.4rem;
        font-weight: 800;
    }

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

<div class="container mt-4 mb-5">
    
    {{-- Заголовок --}}
    <div class="row mb-4 align-items-center">
        <div class="col-md-8">
            <h2 class="section-title"><i class="bi bi-heart-fill text-danger me-2"></i>Список бажань</h2>
            <p class="text-muted ms-3 mb-0">Товари, які ви зберегли на майбутнє</p>
        </div>
        <div class="col-md-4 text-md-end">
            <a href="{{ route('products.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
                <i class="bi bi-arrow-left me-1"></i> До каталогу
            </a>
        </div>
    </div>

    @if($wishlistItems->count() > 0)
        <div class="row">
            @foreach($wishlistItems as $item)
            <div class="col-md-3 mb-4">
                <div class="card product-card h-100">
                    
                    <div class="img-container">
                        <span class="custom-badge">
                            {{ $item->product->category ? $item->product->category->name : 'Аптека' }}
                        </span>
                        
                        {{-- Кнопка ВИДАЛИТИ з обраного --}}
                        <form action="{{ route('wishlist.toggle', $item->product->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn-remove-wish shadow-sm" title="Видалити зі списку">
                                <i class="bi bi-x-lg"></i>
                            </button>
                        </form>

                        @if($item->product->image)
                            <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}">
                        @else
                            <div class="text-center text-muted opacity-25">
                                <i class="bi bi-capsule-pill" style="font-size: 4rem;"></i>
                            </div>
                        @endif
                    </div>

                    <div class="card-body pt-0 d-flex flex-column">
                        <h5 class="card-title fw-bold mt-3">
                            <a href="{{ route('products.show', $item->product->id) }}" class="text-decoration-none text-dark stretched-link">
                                {{ $item->product->name }}
                            </a>
                        </h5>
                        
                        {{-- Очищений опис --}}
                        <p class="text-muted small text-truncate" style="min-height: 20px;">
                            {{ Str::limit(strip_tags($item->product->description), 50) }}
                        </p>
                        
                        <div class="mt-auto d-flex justify-content-between align-items-center border-top pt-3">
                            <div class="price">
                                {{ number_format($item->product->price, 0) }} <span style="font-size: 0.8rem; color: #6b7280;">грн</span>
                            </div>
                            
                            {{-- Кнопка В КОШИК --}}
                            <a href="{{ route('cart.add', $item->product->id) }}" class="action-btn btn-cart shadow-sm d-flex align-items-center justify-content-center" title="В кошик">
                                <i class="bi bi-cart3 fs-5"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @else
        {{-- Якщо список порожній --}}
        <div class="text-center py-5">
            <div class="mb-3 text-muted opacity-25">
                <i class="bi bi-heartbreak" style="font-size: 5rem;"></i>
            </div>
            <h3 class="fw-bold text-muted">Список порожній</h3>
            <p class="text-muted mb-4">Ви ще нічого не додали до обраного.</p>
            <a href="{{ route('products.index') }}" class="btn btn-success rounded-pill px-5 py-2 fw-bold" style="background-color: var(--app-green); border: none;">
                Перейти до покупок
            </a>
        </div>
    @endif

</div>
@endsection