@extends('layout')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Управління категоріями</h2>
        <div>
            <a href="{{ route('admin.index') }}" class="btn btn-outline-secondary me-2">Назад в адмінку</a>
            <a href="{{ route('categories.create') }}" class="btn btn-success text-white" style="background-color: var(--app-green); border: none;">
                + Нова категорія
            </a>
        </div>
    </div>

    @if ($message = Session::get('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-3 mb-4" style="background-color: #d1fae5; color: #065f46;">
            {{ $message }}
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4 py-3">ID</th>
                        <th class="py-3">Назва</th>
                        <th class="text-end pe-4 py-3">Дії</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($categories as $category)
                    <tr>
                        <td class="ps-4 align-middle text-muted">{{ $category->id }}</td>
                        <td class="align-middle fw-bold">{{ $category->name }}</td>
                        <td class="text-end pe-4">
                            <form action="{{ route('categories.destroy', $category->id) }}" method="POST">
                                <a class="btn btn-sm btn-outline-primary border-0 me-1" href="{{ route('categories.edit', $category->id) }}">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger border-0" onclick="return confirm('Видалити цю категорію?')">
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
    
    <div class="d-flex justify-content-center mt-4">
        {{ $categories->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection