@extends('layouts.app')

@section('content')
    <h2>Создать клетку</h2>

    <form action="{{ route('cages.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Название клетки</label>
            <input class="form-control" name="name" value="{{ old('name') }}" required>
            @error('name') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Вместимость</label>
            <input type="number" class="form-control" name="capacity" value="{{ old('capacity') }}" required>
            @error('capacity') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <button class="btn btn-primary">Создать</button>
        <a href="{{ route('cages.index') }}" class="btn btn-outline-secondary">Назад</a>
    </form>
@endsection
