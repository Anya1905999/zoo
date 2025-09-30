@extends('layouts.app')

@section('content')
    <h1>Все животные</h1>

    <div class="row">
        @foreach($animals as $animal)
            <div class="col-md-3 mb-3">
                <div class="card">
                    @if($animal->photo)
                        <img src="{{ asset('storage/'.$animal->photo) }}" class="card-img-top" style="height:160px;object-fit:cover;">
                    @endif
                    <div class="card-body">
                        <h5 class="card-title">{{ $animal->name }}</h5>
                        <p class="card-text"><small>{{ $animal->species }}</small></p>
                        <a href="{{ route('animals.show', $animal) }}" class="btn btn-primary btn-sm">Открыть</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-3">
        {{ $animals->links() }}
    </div>
@endsection
