@extends('layouts.app')

@section('content')
    <h2>Редактировать животное: {{ $animal->name }}</h2>

    <form action="{{ route('animals.update', $animal) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Вид</label>
            <input class="form-control" name="species" value="{{ old('species', $animal->species) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Имя</label>
            <input class="form-control" name="name" value="{{ old('name', $animal->name) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Возраст</label>
            <input class="form-control" name="age" type="number" value="{{ old('age', $animal->age) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Описание</label>
            <textarea name="description" class="form-control">{{ old('description', $animal->description) }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Клетка</label>
            <select name="cage_id" class="form-select">
                <option value="">— без клетки —</option>
                @foreach($cages as $c)
                    <option value="{{ $c->id }}" @if(old('cage_id', $animal->cage_id)==$c->id) selected @endif>
                        {{ $c->name }} ({{ $c->animals_count }}/{{ $c->capacity }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Фото</label>
            <input type="file" name="photo" accept="image/*" class="form-control">
            @if($animal->photo)
                <div class="mt-2">
                    <img src="{{ asset('storage/'.$animal->photo) }}" style="height:120px;object-fit:cover;">
                </div>
            @endif
        </div>

        <button class="btn btn-primary">Сохранить</button>
    </form>
@endsection
