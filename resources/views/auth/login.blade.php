@extends('layout')

@section('content')

<style>
    /* Стиль для полів: зелений фокус, сірий при наведенні */
    .custom-input {
        background-color: #fff;
        border: 1px solid #e5e7eb;
        transition: all 0.3s ease;
        color: #333;
    }
    .custom-input:hover {
        background-color: #f3f4f6;
        border-color: #d1d5db;
    }
    .custom-input:focus {
        background-color: #fff;
        border-color: var(--app-green);
        box-shadow: none; /* Прибираємо синє світіння */
    }
    .input-group-text {
        background-color: #f9fafb;
        border: 1px solid #e5e7eb;
        border-right: none;
        color: #6b7280;
    }
    /* Підсвітка іконки при фокусі */
    .input-group:focus-within .input-group-text {
        border-color: var(--app-green);
        background-color: #fff;
        color: var(--app-green);
    }
    .input-group:focus-within .custom-input {
        border-left: 1px solid var(--app-green); 
    }
</style>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-dark text-white text-center py-4 rounded-top-4">
                    <h3 class="mb-0 fw-bold"><i class="bi bi-box-arrow-in-right me-2"></i>Вхід</h3>
                </div>

                <div class="card-body p-5">
                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        {{-- Email --}}
                        <div class="mb-4">
                            <label for="email" class="form-label fw-bold text-secondary small text-uppercase">Email</label>
                            <div class="input-group">
                                <span class="input-group-text rounded-start-3"><i class="bi bi-envelope"></i></span>
                                <input id="email" type="email" class="form-control custom-input rounded-end-3 py-2 @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="name@example.com">
                            </div>
                            @error('email')
                                <span class="text-danger small mt-1" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        {{-- Пароль --}}
                        <div class="mb-4">
                            <label for="password" class="form-label fw-bold text-secondary small text-uppercase">Пароль</label>
                            <div class="input-group">
                                <span class="input-group-text rounded-start-3"><i class="bi bi-lock"></i></span>
                                <input id="password" type="password" class="form-control custom-input rounded-end-3 py-2 @error('password') is-invalid @enderror" name="password" required autocomplete="current-password" placeholder="••••••••">
                            </div>
                            @error('password')
                                <span class="text-danger small mt-1" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        {{-- Чекбокс --}}
                        <div class="mb-4 form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }} style="cursor: pointer;">
                            <label class="form-check-label text-muted" for="remember" style="cursor: pointer;">
                                Запам'ятати мене
                            </label>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success btn-lg text-white fw-bold shadow-sm" style="background-color: var(--app-green); border: none;">
                                Увійти
                            </button>
                        </div>

                        @if (Route::has('password.request'))
                            <div class="text-center mt-3">
                                <a class="btn btn-link text-decoration-none small text-muted" href="{{ route('password.request') }}">
                                    Забули пароль?
                                </a>
                            </div>
                        @endif
                    </form>
                </div>
            </div>
            
            <div class="text-center mt-4 text-muted">
                Ще не маєте акаунту? <a href="{{ route('register') }}" class="text-decoration-none fw-bold" style="color: var(--app-green);">Зареєструватися</a>
            </div>
        </div>
    </div>
</div>
@endsection