@extends('layout')

@section('content')

{{-- Ті ж самі стилі для цілісності --}}
<style>
    .custom-input, .form-select {
        background-color: #fff;
        border: 1px solid #e5e7eb;
        transition: all 0.3s ease;
        padding: 10px 15px;
    }
    .custom-input:focus, .form-select:focus {
        border-color: var(--app-green);
        box-shadow: none;
    }
    .form-label { font-weight: 600; color: #4b5563; }
    
    .card-header-edit {
        background-color: #fff7ed; /* Світло-помаранчевий фон для редагування */
        color: #d97706;
        padding: 20px;
        border-top-left-radius: 15px;
        border-top-right-radius: 15px;
        border-bottom: 1px solid #fed7aa;
    }
</style>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            
            <div class="d-flex justify-content-between align-items-center mb-4">
                <a href="{{ route('products.index') }}" class="text-decoration-none text-muted fw-bold">
                    <i class="bi bi-arrow-left me-1"></i> Скасувати
                </a>
            </div>

            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header-edit text-center">
                    <h4 class="mb-0 fw-bold"><i class="bi bi-pencil-square me-2"></i>Редагування товару</h4>
                </div>

                <div class="card-body p-4 p-md-5">

                    @if ($errors->any())
                        <div class="alert alert-danger border-0 rounded-3 mb-4">
                            <ul class="mb-0 small">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT') {{-- Важливо для оновлення! --}}

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label">Назва ліків</label>
                                <input type="text" name="name" class="form-control custom-input rounded-3" value="{{ $product->name }}" required>
                            </div>

                            <div class="col-md-6 mb-4">
                                <label class="form-label">Категорія</label>
                                <select name="category_id" class="form-select rounded-3" required>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label">Ціна (грн)</label>
                                <input type="number" step="0.01" name="price" class="form-control custom-input rounded-3" value="{{ $product->price }}" required>
                            </div>

                            <div class="col-md-6 mb-4">
                                <label class="form-label">Оновити фото</label>
                                <input type="file" name="image" class="form-control custom-input rounded-3">
                                
                                {{-- Показ поточного фото --}}
                                @if($product->image)
                                    <div class="mt-3 d-flex align-items-center p-2 border rounded bg-light">
                                        <img src="{{ asset('storage/' . $product->image) }}" width="50" height="50" class="rounded object-fit-contain me-3 bg-white">
                                        <small class="text-muted">Поточне зображення</small>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Опис</label>
                            <textarea name="description" class="form-control custom-input rounded-3" rows="5" required>{{ $product->description }}</textarea>
                        </div>

                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-warning btn-lg text-white fw-bold shadow-sm rounded-pill" style="background-color: #f59e0b; border: none;">
                                Зберегти зміни
                            </button>
                        </div>
                    </form>

                    <hr class="my-5">

                    {{-- Блок видалення (Окремо, внизу) --}}
                    <div class="text-center">
                        <p class="text-muted small">Якщо цей товар більше не потрібен, ви можете його видалити.</p>
                        <button type="button" class="btn btn-outline-danger px-4 rounded-pill fw-bold" data-bs-toggle="modal" data-bs-target="#deleteModal">
                            <i class="bi bi-trash me-2"></i>Видалити товар назавжди
                        </button>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow rounded-4">
      <div class="modal-body text-center p-5">
        <div class="mb-3 text-danger">
            <i class="bi bi-exclamation-circle" style="font-size: 3rem;"></i>
        </div>
        <h4 class="fw-bold mb-3">Ви впевнені?</h4>
        <p class="text-muted mb-4">Ви збираєтесь видалити товар <strong>"{{ $product->name }}"</strong>. Цю дію неможливо скасувати.</p>
        
        <div class="d-flex justify-content-center gap-3">
            <button type="button" class="btn btn-light px-4 rounded-pill fw-bold" data-bs-dismiss="modal">Скасувати</button>
            
            <form action="{{ route('products.destroy', $product->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger px-4 rounded-pill fw-bold">Так, видалити</button>
            </form>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection	