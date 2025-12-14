@extends('layout')

@section('content')

<style>
    /* Стилі карток статистики */
    .stat-card {
        border: none;
        border-radius: 16px;
        color: white;
        padding: 25px;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    .stat-card:hover { 
        transform: translateY(-5px); 
        box-shadow: 0 10px 20px rgba(0,0,0,0.15);
    }
    
    /* Градієнти */
    .bg-gradient-1 { background: linear-gradient(135deg, #10b981, #047857); } /* Товари (Зелений) */
    .bg-gradient-2 { background: linear-gradient(135deg, #3b82f6, #1d4ed8); } /* Категорії (Синій) */
    .bg-gradient-3 { background: linear-gradient(135deg, #f59e0b, #b45309); } /* Користувачі (Помаранчевий) */

    /* Велика фонова іконка */
    .stat-icon-bg {
        position: absolute;
        right: -10px;
        bottom: -10px;
        font-size: 5rem;
        opacity: 0.15;
        transform: rotate(-15deg);
    }

    /* Таблиця */
    .table-custom th {
        background-color: #f9fafb;
        color: #6b7280;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.8rem;
        letter-spacing: 0.5px;
        border-bottom: 1px solid #e5e7eb;
        padding-top: 15px;
        padding-bottom: 15px;
    }
    .table-custom td {
        vertical-align: middle;
        padding-top: 12px;
        padding-bottom: 12px;
    }
    
    /* Міні-фото в адмінці */
    .img-thumbnail-admin {
        width: 50px;
        height: 50px;
        object-fit: contain;
        border-radius: 8px;
        background: #fff;
        border: 1px solid #e5e7eb;
        padding: 2px;
    }
</style>

<div class="container mt-4 mb-5">
    
    {{-- Заголовок --}}
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h2 class="fw-bold text-dark mb-0">Адмін-панель</h2>
            <p class="text-muted small mb-0">Огляд статистики та управління магазином</p>
        </div>
        <a href="{{ route('products.create') }}" class="btn btn-success rounded-pill px-4 py-2 shadow-sm fw-bold" style="background: var(--app-green); border: none;">
            <i class="bi bi-plus-lg me-2"></i>Додати товар
        </a>
    </div>

    {{-- Блок статистики --}}
    <div class="row g-4 mb-5">
        
        {{-- 1. ТОВАРИ --}}
        <div class="col-md-4">
            <div class="stat-card bg-gradient-1 shadow-sm">
                <div class="z-1 position-relative">
                    <h5 class="opacity-90 mb-1">Товарів у базі</h5>
                    <h2 class="fw-bold mb-3 display-5">{{ $productsCount }}</h2>
                    <a href="{{ route('products.create') }}" class="btn btn-sm btn-light text-success fw-bold rounded-pill px-3 shadow-sm border-0">
                        <i class="bi bi-plus-circle me-1"></i> Додати
                    </a>
                </div>
                <i class="bi bi-capsule stat-icon-bg"></i>
            </div>
        </div>

        {{-- 2. КАТЕГОРІЇ (Оновлено: посилання на categories.index) --}}
        <div class="col-md-4">
            <div class="stat-card bg-gradient-2 shadow-sm">
                <div class="z-1 position-relative">
                    <h5 class="opacity-90 mb-1">Категорій</h5>
                    <h2 class="fw-bold mb-3 display-5">{{ $categoriesCount }}</h2>
                    <a href="{{ route('categories.index') }}" class="btn btn-sm btn-light text-primary fw-bold rounded-pill px-3 shadow-sm border-0">
                        Управління <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
                <i class="bi bi-tags stat-icon-bg"></i>
            </div>
        </div>

        {{-- 3. КОРИСТУВАЧІ --}}
        <div class="col-md-4">
            <div class="stat-card bg-gradient-3 shadow-sm">
                <div class="z-1 position-relative">
                    <h5 class="opacity-90 mb-1">Користувачів</h5>
                    <h2 class="fw-bold mb-3 display-5">{{ $usersCount }}</h2>
                    <span class="badge bg-white text-warning bg-opacity-25 border border-white border-opacity-25">
                        Активні клієнти
                    </span>
                </div>
                <i class="bi bi-people stat-icon-bg"></i>
            </div>
        </div>
    </div>

    {{-- Таблиця товарів --}}
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-header bg-white py-3 px-4 border-bottom">
            <h5 class="mb-0 fw-bold"><i class="bi bi-list-ul me-2 text-success"></i>Останні товари</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-custom mb-0">
                    <thead>
                        <tr>
                            <th scope="col" class="ps-4">ID</th>
                            <th scope="col">Фото</th>
                            <th scope="col">Назва</th>
                            <th scope="col">Категорія</th>
                            <th scope="col">Ціна</th>
                            <th scope="col" class="text-end pe-4">Дії</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $product)
                        <tr>
                            <td class="ps-4 text-muted fw-bold">#{{ $product->id }}</td>
                            <td>
                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" class="img-thumbnail-admin">
                                @else
                                    <div class="img-thumbnail-admin d-flex align-items-center justify-content-center text-muted bg-light">
                                        <i class="bi bi-image"></i>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('products.show', $product->id) }}" class="text-decoration-none fw-bold text-dark">
                                    {{ $product->name }}
                                </a>
                            </td>
                            <td>
                                <span class="badge rounded-pill bg-light text-dark border fw-normal px-3 py-2">
                                    {{ $product->category ? $product->category->name : '—' }}
                                </span>
                            </td>
                            <td class="fw-bold text-success">{{ number_format($product->price, 2) }} грн</td>
                            <td class="text-end pe-4">
                                <div class="btn-group shadow-sm rounded-3" role="group">
                                    <a href="{{ route('products.edit', $product->id) }}" class="btn btn-sm btn-white border text-primary" title="Редагувати">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    
                                    {{-- Форма видалення --}}
                                    <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Ви дійсно хочете видалити {{ $product->name }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-white border text-danger" title="Видалити" style="border-left: none;">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        
        {{-- Пагінація --}}
        <div class="card-footer bg-white border-0 py-3">
            <div class="d-flex justify-content-center">
                {{ $products->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
@endsection