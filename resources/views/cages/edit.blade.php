@extends('layouts.app')

@section('content')
    <h2>Редактировать клетку: {{ $cage->name }}</h2>

    <form action="{{ route('cages.update', $cage) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label">Название</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $cage->name) }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Вместимость</label>
            <input type="number" name="capacity" class="form-control" value="{{ old('capacity', $cage->capacity) }}" min="1" required>
            <small class="form-text text-muted">Текущих животных в клетке: {{ $cage->animals()->count() }}</small>
        </div>
        <button class="btn btn-primary">Сохранить</button>
    </form>
@endsection
