@extends('layouts.app')

@section('content')
    <h2>Клетка: {{ $cage->name }}</h2>
    <p>Вместимость: {{ $cage->capacity }}</p>

    <div class="mb-3">
        @auth
            <a href="{{ route('animals.create', ['cage_id' => $cage->id]) }}" class="btn btn-success">Добавить животное</a>
        @else
            <a href="{{ route('login') }}" class="btn btn-outline-primary">Войти, чтобы добавить</a>
        @endauth
        <a href="{{ route('cages.index') }}" class="btn btn-outline-secondary">Назад к клеткам</a>
    </div>


    <h4>Животные в клетке ({{ $cage->animals->count() }})</h4>
    <div class="row">
        @forelse($cage->animals as $animal)
            <div class="col-md-4 mb-3">
                <div class="card">
                    @if($animal->photo)
                        <img src="{{ asset('storage/'.$animal->photo) }}" class="card-img-top" style="height:180px;object-fit:cover;">
                    @endif
                    <div class="card-body">
                        <h5 class="card-title">{{ $animal->name }} ({{ $animal->species }})</h5>
                        <p class="card-text">Возраст: {{ $animal->age ?? 'не указан' }}</p>
                        <a href="{{ route('animals.show', $animal) }}" class="btn btn-primary btn-sm">Подробнее</a>
                        @auth
                            <a href="{{ route('animals.edit', $animal) }}" class="btn btn-outline-secondary btn-sm">Редактировать</a>

                            <a href="{{ route('animals.edit', $animal) }}#move" class="btn btn-warning btn-sm">Переселить</a>

                            <form action="{{ route('animals.destroy', $animal) }}" method="POST" class="d-inline" onsubmit="return confirm('Удалить животное?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm">Удалить</button>
                            </form>
                        @endauth
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12"><p>В клетке пока нет животных.</p></div>
        @endforelse
    </div>
@endsection
