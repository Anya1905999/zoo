@extends('layouts.app')

@section('content')
    <h2>Добавить животное</h2>

    <form action="{{ route('animals.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label class="form-label">Вид (species)</label>
            <input class="form-control" name="species" value="{{ old('species') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Имя</label>
            <input class="form-control" name="name" value="{{ old('name') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Возраст</label>
            <input class="form-control" name="age" type="number" value="{{ old('age') }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Описание</label>
            <textarea name="description" class="form-control">{{ old('description') }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Клетка (необязательно)</label>
            <select name="cage_id" class="form-select">
                <option value="">— без клетки —</option>
                @foreach($cages as $c)
                    <option value="{{ $c->id }}">
                        {{ $c->name }} ({{ $c->animals_count }}/{{ $c->capacity }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Фото (опция)</label>
            <input type="file" name="photo" accept="image/*" class="form-control">
        </div>

        <button class="btn btn-primary">Добавить</button>
    </form>
@endsection
