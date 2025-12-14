@extends('layout')

@section('content')

{{-- Стилі для полів (ті ж самі, що в реєстрації) --}}
<style>
    .custom-input, .form-select {
        background-color: #fff;
        border: 1px solid #e5e7eb;
        transition: all 0.3s ease;
        color: #333;
        padding: 10px 15px;
    }
    .custom-input:hover, .form-select:hover {
        background-color: #f9fafb;
        border-color: #d1d5db;
    }
    .custom-input:focus, .form-select:focus {
        background-color: #fff;
        border-color: var(--app-green);
        box-shadow: none;
    }
    
    .form-label {
        font-weight: 600;
        color: #4b5563;
        font-size: 0.9rem;
        margin-bottom: 8px;
    }

    .card-header-custom {
        background-color: var(--text-dark); /* Темний заголовок */
        color: #fff;
        padding: 20px;
        border-top-left-radius: 15px;
        border-top-right-radius: 15px;
    }
</style>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            
            <div class="d-flex justify-content-between align-items-center mb-4">
                <a href="{{ route('products.index') }}" class="text-decoration-none text-muted fw-bold">
                    <i class="bi bi-arrow-left me-1"></i> Назад до каталогу
                </a>
            </div>

            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header-custom text-center">
                    <h4 class="mb-0 fw-bold"><i class="bi bi-plus-circle me-2"></i>Додати новий товар</h4>
                </div>

                <div class="card-body p-4 p-md-5">
                    
                    {{-- Виведення помилок --}}
                    @if ($errors->any())
                        <div class="alert alert-danger border-0 rounded-3 mb-4">
                            <strong>Увага!</strong> Перевірте введені дані:<br>
                            <ul class="mb-0 mt-2 small">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="row">
                            {{-- Назва --}}
                            <div class="col-md-6 mb-4">
                                <label class="form-label">Назва ліків <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control custom-input rounded-3" value="{{ old('name') }}" placeholder="Наприклад: Анальгін" required>
                            </div>

                            {{-- Категорія --}}
                            <div class="col-md-6 mb-4">
                                <label class="form-label">Категорія <span class="text-danger">*</span></label>
                                <select name="category_id" class="form-select rounded-3" required>
                                    <option value="">Оберіть зі списку...</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            {{-- Ціна --}}
                            <div class="col-md-6 mb-4">
                                <label class="form-label">Ціна (грн) <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="number" step="0.01" name="price" class="form-control custom-input rounded-3" value="{{ old('price') }}" placeholder="0.00" required>
                                </div>
                            </div>

                            {{-- Фото --}}
                            <div class="col-md-6 mb-4">
                                <label class="form-label">Фото товару</label>
                                <input type="file" name="image" class="form-control custom-input rounded-3">
                                <div class="form-text small">Формати: jpg, png. Макс: 2MB</div>
                            </div>
                        </div>

                        {{-- Опис --}}
                        <div class="mb-4">
                            <label class="form-label">Опис та інструкція <span class="text-danger">*</span></label>
                            <textarea name="description" class="form-control custom-input rounded-3" rows="5" placeholder="Введіть детальний опис..." required>{{ old('description') }}</textarea>
                        </div>

                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-success btn-lg text-white fw-bold shadow-sm rounded-pill" style="background-color: var(--app-green); border: none;">
                                <i class="bi bi-check-lg me-2"></i>Створити товар
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection