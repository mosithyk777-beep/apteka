@extends('layout')

@section('content')

<style>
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
        box-shadow: none;
    }
    .input-group-text {
        background-color: #f9fafb;
        border: 1px solid #e5e7eb;
        border-right: none;
        color: #6b7280;
    }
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
        <div class="col-md-6">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-dark text-white text-center py-4 rounded-top-4">
                    <h3 class="mb-0 fw-bold"><i class="bi bi-person-plus me-2"></i>Реєстрація</h3>
                </div>

                <div class="card-body p-5">
                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        {{-- Ім'я --}}
                        <div class="mb-4">
                            <label class="form-label fw-bold text-secondary small text-uppercase">Ім'я</label>
                            <div class="input-group">
                                <span class="input-group-text rounded-start-3"><i class="bi bi-person"></i></span>
                                <input id="name" type="text" class="form-control custom-input rounded-end-3 py-2 @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus placeholder="Введіть ім'я">
                            </div>
                            @error('name')
                                <span class="text-danger small mt-1"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        {{-- Email --}}
                        <div class="mb-4">
                            <label class="form-label fw-bold text-secondary small text-uppercase">Email</label>
                            <div class="input-group">
                                <span class="input-group-text rounded-start-3"><i class="bi bi-envelope"></i></span>
                                <input id="email" type="email" class="form-control custom-input rounded-end-3 py-2 @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="name@example.com">
                            </div>
                            @error('email')
                                <span class="text-danger small mt-1"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        {{-- Пароль --}}
                        <div class="mb-4">
                            <label class="form-label fw-bold text-secondary small text-uppercase">Пароль</label>
                            <div class="input-group">
                                <span class="input-group-text rounded-start-3"><i class="bi bi-lock"></i></span>
                                <input id="password" type="password" class="form-control custom-input rounded-end-3 py-2 @error('password') is-invalid @enderror" name="password" required autocomplete="new-password" placeholder="••••••••">
                            </div>
                            @error('password')
                                <span class="text-danger small mt-1"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        {{-- Повтор пароля --}}
                        <div class="mb-5">
                            <label class="form-label fw-bold text-secondary small text-uppercase">Повторіть пароль</label>
                            <div class="input-group">
                                <span class="input-group-text rounded-start-3"><i class="bi bi-shield-lock"></i></span>
                                <input id="password-confirm" type="password" class="form-control custom-input rounded-end-3 py-2" name="password_confirmation" required autocomplete="new-password" placeholder="••••••••">
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success btn-lg text-white fw-bold shadow-sm" style="background-color: var(--app-green); border: none;">
                                Зареєструватися
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            <div class="text-center mt-4 text-muted">
                Вже є акаунт? <a href="{{ route('login') }}" class="text-decoration-none fw-bold" style="color: var(--app-green);">Увійти тут</a>
            </div>
        </div>
    </div>
</div>
@endsection