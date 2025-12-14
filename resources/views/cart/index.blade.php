@extends('layout')

@section('content')

<style>
    :root {
        --app-green: #10b981;
        --text-dark: #1f2937;
    }

    .cart-container {
        background-color: #fff;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        overflow: hidden;
    }

    .table-cart th {
        background-color: #f9fafb;
        font-weight: 600;
        color: #6b7280;
        text-transform: uppercase;
        font-size: 0.85rem;
        padding: 15px;
        border-bottom: 1px solid #e5e7eb;
    }

    .table-cart td {
        vertical-align: middle;
        padding: 15px;
        border-bottom: 1px solid #f3f4f6;
    }

    .product-img-cart {
        width: 60px;
        height: 60px;
        object-fit: contain;
        border-radius: 8px;
        border: 1px solid #e5e7eb;
        padding: 5px;
        background: #fff;
    }

    .btn-remove {
        color: #ef4444;
        background: #fee2e2;
        border: none;
        width: 35px;
        height: 35px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: 0.2s;
    }
    .btn-remove:hover {
        background: #ef4444;
        color: #fff;
    }

    .summary-card {
        background-color: #f8fafc;
        border-radius: 16px;
        padding: 25px;
        border: 1px solid #e2e8f0;
    }

    .btn-checkout {
        background-color: var(--app-green);
        color: #fff;
        border: none;
        font-weight: 600;
        padding: 12px;
        border-radius: 50px;
        transition: 0.3s;
    }
    .btn-checkout:hover {
        background-color: #059669;
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(16, 185, 129, 0.3);
    }
</style>

<div class="container mt-4 mb-5">
    
    <h2 class="fw-bold mb-4 text-dark"><i class="bi bi-cart3 me-2 text-success"></i>Ваш кошик</h2>

    @if(session('cart') && count(session('cart')) > 0)
        <div class="row">
            {{-- Список товарів --}}
            <div class="col-lg-8 mb-4">
                <div class="cart-container">
                    <div class="table-responsive">
                        <table class="table table-cart mb-0">
                            <thead>
                                <tr>
                                    <th width="50%">Товар</th>
                                    <th>Ціна</th>
                                    <th>Кількість</th>
                                    <th>Сума</th>
                                    <th class="text-end">Дія</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $total = 0 @endphp
                                @foreach(session('cart') as $id => $details)
                                    @php 
                                        $subtotal = $details['price'] * $details['quantity'];
                                        $total += $subtotal;
                                    @endphp
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if($details['image'])
                                                    <img src="{{ asset('storage/'.$details['image']) }}" class="product-img-cart me-3">
                                                @else
                                                    <div class="product-img-cart me-3 d-flex align-items-center justify-content-center text-muted">
                                                        <i class="bi bi-capsule"></i>
                                                    </div>
                                                @endif
                                                <div>
                                                    <h6 class="mb-0 fw-bold text-dark">{{ $details['name'] }}</h6>
                                                    <small class="text-muted">Код: {{ $id }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="fw-semibold">{{ number_format($details['price'], 2) }} ₴</td>
                                        <td>
                                            <span class="badge bg-light text-dark border px-3 py-2 rounded-pill">
                                                {{ $details['quantity'] }} шт.
                                            </span>
                                        </td>
                                        <td class="fw-bold text-success">{{ number_format($subtotal, 2) }} ₴</td>
                                        <td class="text-end">
                                            {{-- Кнопка видалення --}}
                                            <form action="{{ route('cart.remove') }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <input type="hidden" name="id" value="{{ $id }}">
                                                <button class="btn-remove ms-auto" title="Видалити з кошика">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                
                {{-- Кнопка "Продовжити покупки" --}}
                <div class="mt-3">
                    <a href="{{ route('products.index') }}" class="text-decoration-none text-muted fw-bold">
                        <i class="bi bi-arrow-left me-1"></i> Повернутися до каталогу
                    </a>
                </div>
            </div>

            {{-- Блок "Разом" --}}
            <div class="col-lg-4">
                <div class="summary-card shadow-sm">
                    <h5 class="fw-bold mb-4">Підсумок замовлення</h5>
                    
                    <div class="d-flex justify-content-between mb-3 text-muted">
                        <span>Вартість товарів:</span>
                        <span>{{ number_format($total, 2) }} ₴</span>
                    </div>
                    <div class="d-flex justify-content-between mb-4 text-muted">
                        <span>Знижка:</span>
                        <span>0.00 ₴</span>
                    </div>
                    
                    <hr class="opacity-10 mb-4">
                    
                    <div class="d-flex justify-content-between mb-4 align-items-center">
                        <span class="fs-5 fw-bold text-dark">До сплати:</span>
                        <span class="fs-4 fw-bold text-success">{{ number_format($total, 2) }} ₴</span>
                    </div>

                    <button class="btn btn-checkout w-100 shadow-sm">
                        Оформити замовлення <i class="bi bi-arrow-right ms-2"></i>
                    </button>
                    
                    <div class="mt-3 text-center small text-muted">
                        <i class="bi bi-shield-lock me-1"></i> Безпечна оплата
                    </div>
                </div>
            </div>
        </div>
    @else
        {{-- Якщо кошик порожній --}}
        <div class="text-center py-5">
            <div class="mb-4 text-muted opacity-25">
                <i class="bi bi-cart-x" style="font-size: 6rem;"></i>
            </div>
            <h3 class="fw-bold text-muted mb-3">Ваш кошик порожній</h3>
            <p class="text-muted mb-4">Ви ще не додали жодного товару. Перегляньте наш каталог, там багато цікавого!</p>
            <a href="{{ route('products.index') }}" class="btn btn-success rounded-pill px-5 py-2 fw-bold shadow-sm" style="background-color: var(--app-green); border: none;">
                Перейти до покупок
            </a>
        </div>
    @endif

</div>
@endsection