<!doctype html>
<html lang="uk">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Аптека - Каталог</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        :root {
            --app-green: #10b981; 
            --app-dark: #1f2937;  
            --app-light: #f9fafb; 
        }

        body {
            background-color: var(--app-light);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding-top: 80px; 
        }

        /* --- НАВІГАЦІЯ --- */
        .navbar-custom {
            background-color: var(--app-dark);
            padding: 12px 0;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .navbar-brand {
            color: #fff !important;
            font-weight: 700;
            font-size: 1.5rem;
            letter-spacing: 1px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .brand-icon {
            color: var(--app-green);
            font-size: 1.8rem;
        }

        .nav-link {
            color: rgba(255,255,255,0.7) !important;
            font-weight: 500;
            transition: all 0.3s;
        }

        .nav-link:hover, .nav-link.active {
            color: var(--app-green) !important;
        }

        /* --- ІКОНКИ КОШИКА ТА ОБРАНОГО --- */
        .nav-icon-btn {
            position: relative;
            font-size: 1.3rem;
            padding: 5px 12px;
            color: rgba(255,255,255,0.8);
            transition: 0.3s;
        }
        .nav-icon-btn:hover {
            color: var(--app-green);
            transform: scale(1.1);
        }
        
        .badge-notification {
            position: absolute;
            top: 2px;
            right: 2px;
            font-size: 0.65rem;
            padding: 3px 5px;
            border-radius: 50%;
            border: 2px solid var(--app-dark);
        }

        /* --- ПОШУК (Стиль "Пігулка") --- */
        .search-pill .form-control {
            border-radius: 50px 0 0 50px;
            border: 2px solid var(--app-green); 
            padding-left: 20px;
            font-size: 0.95rem;
            background-color: #fff; 
            color: #333;
            transition: background-color 0.3s ease;
        }
        
        .search-pill .form-control:hover {
            background-color: #f3f4f6; 
        }

        .search-pill .form-control:focus {
            background-color: #fff;
            box-shadow: none; 
            border-color: var(--app-green); 
            z-index: 2;
        }

        .search-pill .btn {
            border-radius: 0 50px 50px 0;
            background-color: var(--app-green);
            border: none;
            padding: 0 25px;
            transition: all 0.3s ease;
        }

        .search-pill .btn:hover {
            background-color: #059669;
        }

        /* --- СТИЛЬНА ПАГІНАЦІЯ (НОВЕ!) --- */
        .pagination {
            justify-content: center; /* По центру */
            gap: 5px; /* Відступ між кнопками */
            margin-top: 20px;
        }
        
        .page-item .page-link {
            border: none;
            border-radius: 50%; /* Робимо круглими */
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--app-dark);
            font-weight: 600;
            background-color: #fff;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
        }

        /* При наведенні */
        .page-item .page-link:hover {
            background-color: #f3f4f6;
            color: var(--app-green);
            transform: translateY(-3px); /* Ефект підняття */
        }

        /* Активна сторінка (Зелена) */
        .page-item.active .page-link {
            background-color: var(--app-green);
            color: #fff;
            box-shadow: 0 4px 10px rgba(16, 185, 129, 0.4); /* Зелена тінь */
        }
        
        /* Неактивні стрілки */
        .page-item.disabled .page-link {
            background-color: transparent;
            color: #d1d5db;
            box-shadow: none;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-md navbar-dark navbar-custom fixed-top">
  <div class="container">
    {{-- Логотип --}}
    <a class="navbar-brand" href="{{ route('products.index') }}">
        <i class="bi bi-heart-pulse-fill brand-icon"></i>
        APTEKA
    </a>
    
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
      <span class="navbar-toggler-icon"></span>
    </button>
    
    <div class="collapse navbar-collapse" id="navbarCollapse">
      {{-- Ліве меню --}}
      <ul class="navbar-nav me-auto mb-2 mb-md-0">
        <li class="nav-item">
          <a class="nav-link active" href="{{ route('products.index') }}">Каталог</a>
        </li>
      </ul>
      
      {{-- Пошук --}}
      <form class="d-flex ms-auto mt-3 mt-md-0 me-4" action="{{ route('products.index') }}" method="GET">
        <div class="input-group search-pill">
            <input type="text" class="form-control" placeholder="Пошук..." name="search" value="{{ request('search') }}">
            <button class="btn btn-success" type="submit">
                <i class="bi bi-search text-white"></i>
            </button>
        </div>
      </form>

      {{-- Праве меню (Іконки + Профіль) --}}
      <ul class="navbar-nav align-items-center">
        
        {{-- 1. ОБРАНЕ --}}
        <li class="nav-item">
            <a class="nav-link nav-icon-btn" href="{{ route('wishlist.index') }}" title="Мої бажання">
                <i class="bi bi-heart"></i>
                <span class="badge bg-danger badge-notification">{{ $wishlistCount ?? 0 }}</span>
            </a>
        </li>

        {{-- 2. КОШИК --}}
        <li class="nav-item me-2">
            <a class="nav-link nav-icon-btn" href="{{ route('cart.index') }}" title="Кошик">
                <i class="bi bi-cart3"></i>
                <span class="badge bg-success badge-notification">{{ $cartCount ?? 0 }}</span>
            </a>
        </li>

        <div class="vr bg-secondary d-none d-md-block mx-2" style="height: 25px; opacity: 0.5;"></div>

        {{-- 3. АВТОРИЗАЦІЯ --}}
        @guest
            <li class="nav-item ms-2">
                <a class="nav-link" href="{{ route('login') }}">Вхід</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('register') }}">Реєстрація</a>
            </li>
        @else
            <li class="nav-item dropdown ms-2">
                <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown">
                    <span class="me-2 d-none d-lg-inline">{{ Auth::user()->name }}</span>
                    <i class="bi bi-person-circle fs-5"></i>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                    <li>
                        <a class="dropdown-item fw-bold" href="{{ route('profile.index') }}">
                            <i class="bi bi-person-badge me-2"></i>Мій кабінет
                        </a>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <a class="dropdown-item text-danger" href="{{ route('logout') }}"
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="bi bi-box-arrow-left me-2"></i>Вихід
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </li>
                </ul>
            </li>

            {{-- 4. КНОПКА АДМІНКИ --}}
            @if(Auth::user()->is_admin)
                <li class="nav-item ms-3">
                    <a class="btn btn-sm text-white fw-bold shadow-sm rounded-pill px-3 d-flex align-items-center gap-2" 
                       href="{{ route('admin.index') }}" 
                       style="background-color: var(--app-green); border: none; transition: 0.3s;"
                       onmouseover="this.style.backgroundColor='#059669'" 
                       onmouseout="this.style.backgroundColor='#10b981'">
                        
                        <i class="bi bi-speedometer2"></i> 
                        <span style="letter-spacing: 0.5px; font-size: 0.85rem;">ADMIN</span>
                    </a>
                </li>
            @endif

        @endguest
      </ul>

    </div>
  </div>
</nav>

<main class="container">
    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>