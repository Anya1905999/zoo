@extends('layouts.app')

@section('content')
    <div class="row">
        <div class="col-md-4">
            @if($animal->photo)
                <img src="{{ asset('storage/'.$animal->photo) }}" class="img-fluid rounded">
            @endif
        </div>
        <div class="col-md-8">
            <h2>{{ $animal->name }} ({{ $animal->species }})</h2>
            <p><strong>Возраст:</strong> {{ $animal->age ?? 'не указан' }}</p>
            <p><strong>Клетка:</strong> @if($animal->cage) <a href="{{ route('cages.show', $animal->cage) }}">{{ $animal->cage->name }}</a> @else — не определена @endif</p>
            <p><strong>Описание:</strong><br>{{ $animal->description ?? '-' }}</p>

            @auth
                <a href="{{ route('animals.edit', $animal) }}" class="btn btn-outline-secondary">Редактировать</a>

                <form action="{{ route('animals.destroy', $animal) }}" method="POST" class="d-inline" onsubmit="return confirm('Удалить животное?');">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger">Удалить</button>
                </form>
            @endauth
        </div>
    </div>
@endsection
