@extends('layout')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-white border-0 pt-4 pb-0 text-center">
                    <h4 class="fw-bold">Нова категорія</h4>
                </div>
                <div class="card-body p-5">
                    
                    @if ($errors->any())
                        <div class="alert alert-danger rounded-3 mb-3">
                            <ul class="mb-0 small">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('categories.store') }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label class="form-label fw-bold text-muted">Назва категорії</label>
                            <input type="text" name="name" class="form-control rounded-3 py-2" placeholder="Наприклад: Мазі" required>
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success text-white fw-bold py-2" style="background-color: var(--app-green); border: none;">Зберегти</button>
                            <a href="{{ route('categories.index') }}" class="btn btn-light text-muted">Скасувати</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection