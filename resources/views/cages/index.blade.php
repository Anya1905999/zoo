@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Клетки</h1>
        <div class="text-end">
            <div>В зоопарке сейчас: <strong>{{ $totalAnimals ?? \App\Models\Animal::count() }}</strong> животных</div>
        </div>
    </div>

    <div class="row">
        @forelse($cages as $cage)
            <div class="col-md-4 mb-3">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title">{{ $cage->name }}</h5>
                        <p>Вместимость: {{ $cage->capacity }}</p>
                        <p>Заселено: {{ $cage->animals_count }}</p>
                        <a href="{{ route('cages.show', $cage) }}" class="btn btn-primary btn-sm">Просмотреть</a>
                        <a href="{{ route('cages.edit', $cage) }}" class="btn btn-outline-secondary btn-sm">Редактировать</a>
                        {{-- удаление: обычный HTML-форм --}}
                        <form action="{{ route('cages.destroy', $cage) }}" method="POST" class="d-inline" onsubmit="return confirm('Удалить клетку?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">Удалить</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12"><p>Клеток пока нет. <a href="{{ route('cages.create') }}">Создать первую клетку</a></p></div>
        @endforelse
    </div>
@endsection
