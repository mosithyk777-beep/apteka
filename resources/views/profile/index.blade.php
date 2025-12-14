@extends('layout')

@section('content')

<style>
    :root {
        --app-green: #10b981;
        --text-dark: #1f2937;
    }

    /* Картка профілю */
    .profile-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        text-align: center;
        padding: 30px;
        position: relative;
        overflow: hidden;
    }
    
    .profile-avatar {
        width: 100px;
        height: 100px;
        background-color: #f3f4f6;
        color: var(--text-dark);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 3rem;
        margin: 0 auto 15px;
        border: 2px solid var(--app-green);
    }

    .profile-name {
        font-weight: 800;
        color: var(--text-dark);
        margin-bottom: 5px;
    }

    .profile-email {
        color: #6b7280;
        font-size: 0.9rem;
        margin-bottom: 20px;
    }

    /* Блок контактів (Статичний) */
    .support-card {
        background-color: #f0fdf4;
        border: 1px dashed var(--app-green);
        border-radius: 16px;
        padding: 25px;
    }
    
    .contact-row {
        display: flex;
        align-items: center;
        margin-bottom: 15px;
        background: #fff;
        padding: 10px;
        border-radius: 12px;
        border: 1px solid #e5e7eb;
    }
    
    .contact-icon-box {
        width: 40px;
        height: 40px;
        background-color: var(--app-green);
        color: #fff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        margin-right: 15px;
    }

    /* Статистика справа */
    .stat-box {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        padding: 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        transition: 0.3s;
    }
    .stat-box:hover {
        border-color: var(--app-green);
        box-shadow: 0 10px 20px rgba(16, 185, 129, 0.1);
        transform: translateY(-3px);
    }

    .stat-icon {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }

    .bg-green-light { background-color: #d1fae5; color: #065f46; }
    .bg-red-light { background-color: #fee2e2; color: #991b1b; }

    /* Меню */
    .profile-menu-btn {
        display: block;
        padding: 15px;
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        margin-bottom: 10px;
        text-decoration: none;
        color: var(--text-dark);
        font-weight: 600;
        transition: 0.2s;
        display: flex;
        align-items: center;
    }
    .profile-menu-btn:hover {
        background-color: #f9fafb;
        color: var(--app-green);
        border-color: var(--app-green);
    }
    .profile-menu-btn i {
        font-size: 1.2rem;
        margin-right: 15px;
        color: #9ca3af;
    }
    .profile-menu-btn:hover i {
        color: var(--app-green);
    }
</style>

<div class="container mt-4 mb-5">
    <h2 class="fw-bold mb-4 text-dark ps-2 border-start border-5 border-success">Особистий кабінет</h2>

    <div class="row">
        
        {{-- ЛІВА КОЛОНКА --}}
        <div class="col-md-4 mb-4">
            
            {{-- Картка Юзера --}}
            <div class="profile-card shadow-sm mb-4">
                <div class="profile-avatar">
                    <i class="bi bi-person"></i>
                </div>
                <h4 class="profile-name">{{ $user->name }}</h4>
                <p class="profile-email">{{ $user->email }}</p>
                
                <div class="badge bg-light text-dark border px-3 py-2 rounded-pill mb-4">
                    {{ $user->is_admin ? 'Адміністратор' : 'Клієнт магазину' }}
                </div>

                <a href="{{ route('logout') }}" 
                   onclick="event.preventDefault(); document.getElementById('logout-form-profile').submit();"
                   class="btn btn-outline-danger w-100 rounded-pill fw-bold">
                    <i class="bi bi-box-arrow-right me-2"></i> Вийти
                </a>
                <form id="logout-form-profile" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
            </div>

            {{-- БЛОК КОНТАКТІВ --}}
            <div class="support-card shadow-sm">
                <h5 class="fw-bold mb-3"><i class="bi bi-headset me-2"></i>Підтримка</h5>
                <p class="small text-muted mb-3">Виникли питання або хочете співпрацювати? Зв'яжіться з нами:</p>
                
                <div class="contact-row">
                    <div class="contact-icon-box"><i class="bi bi-telegram"></i></div>
                    <div>
                        <small class="text-muted d-block" style="font-size: 0.7rem;">TELEGRAM</small>
                        <span class="fw-bold text-dark">@apteka_manager</span>
                    </div>
                </div>

                <div class="contact-row">
                    <div class="contact-icon-box"><i class="bi bi-telephone-fill"></i></div>
                    <div>
                        <small class="text-muted d-block" style="font-size: 0.7rem;">ГАРЯЧА ЛІНІЯ</small>
                        <span class="fw-bold text-dark">+38 (099) 123-45-67</span>
                    </div>
                </div>

                <div class="contact-row mb-0">
                    <div class="contact-icon-box"><i class="bi bi-envelope-fill"></i></div>
                    <div>
                        <small class="text-muted d-block" style="font-size: 0.7rem;">EMAIL</small>
                        <span class="fw-bold text-dark">support@apteka.ua</span>
                    </div>
                </div>
            </div>

        </div>

        {{-- ПРАВА КОЛОНКА --}}
        <div class="col-md-8">
            
            {{-- Статистика (ОНОВЛЕНО) --}}
            <div class="row g-3 mb-4">
                
                {{-- 1. ОБРАНІ ТОВАРИ --}}
                <div class="col-md-6">
                    <a href="{{ route('wishlist.index') }}" class="text-decoration-none">
                        <div class="stat-box shadow-sm">
                            <div>
                                <h6 class="text-muted mb-1">Обрані товари</h6>
                                <h3 class="fw-bold mb-0 text-dark">{{ $wishlistCount }}</h3>
                            </div>
                            <div class="stat-icon bg-red-light">
                                <i class="bi bi-heart-fill"></i>
                            </div>
                        </div>
                    </a>
                </div>

                {{-- 2. ТОВАРІВ В КОШИКУ (ЗМІНЕНО) --}}
                <div class="col-md-6">
                    <a href="{{ route('cart.index') }}" class="text-decoration-none">
                        <div class="stat-box shadow-sm">
                            <div>
                                <h6 class="text-muted mb-1">Товарів в кошику</h6>
                                <h3 class="fw-bold mb-0 text-dark">{{ $cartCount }}</h3>
                            </div>
                            <div class="stat-icon bg-green-light">
                                <i class="bi bi-cart3"></i>
                            </div>
                        </div>
                    </a>
                </div>
            </div>

            <h5 class="fw-bold mb-3 text-dark">Меню управління</h5>
            
            <div class="row">
                <div class="col-12">
					<a href="{{ route('cart.index') }}" class="profile-menu-btn shadow-sm">
                        <i class="bi bi-cart3"></i> Мій кошик
                    </a>
                    <a href="{{ route('wishlist.index') }}" class="profile-menu-btn shadow-sm">
                        <i class="bi bi-heart"></i> Список бажань
                    </a>
                    
                    @if($user->is_admin)
                        <a href="{{ route('admin.index') }}" class="profile-menu-btn shadow-sm" style="border-color: var(--app-green); background-color: #f0fdf4;">
                            <i class="bi bi-speedometer2 text-success"></i> 
                            <span class="text-success">Перейти в Адмін-панель</span>
                        </a>
                    @endif
                </div>
            </div>

        </div>
    </div>
</div>
@endsection