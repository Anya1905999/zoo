<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Виртуальный зоопарк</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ route('cages.index') }}">🦁 Виртуальный зоопарк</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="{{ route('cages.index') }}">Клетки</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('animals.index') }}">Все животные</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('cages.create') }}">Создать клетку</a></li>
            </ul>

            <ul class="navbar-nav">
                @auth
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="btn btn-outline-secondary btn-sm" type="submit">Выйти ({{ auth()->user()->email }})</button>
                        </form>
                    </li>
                @else
                    {{-- логин НЕ в навигации по ТЗ; показываем кнопку только если нужно — но оставим простую ссылку --}}
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Войти</a></li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

<div class="container">
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')
</body>
</html>
