<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'NovaShop') | NovaShop</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header class="header">
        <div class="container navbar">
            <a href="{{ route('products.index') }}" class="logo">
                Nova<span>Shop</span>
            </a>

            <nav class="navigation">
                <a href="{{ route('products.index') }}">Каталог</a>

                @auth
                    @can('create', \App\Models\Product::class)
                        <a href="{{ route('products.create') }}">
                            Додати товар
                        </a>
                    @endcan

                    <span class="user-name">
                        {{ auth()->user()->name }}
                    </span>

                    <span class="role-badge">
                        {{ auth()->user()->isAdmin() ? 'Адміністратор' : 'Покупець' }}
                    </span>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-outline">
                            Вийти
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary">
                        Увійти
                    </a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="container main-content">
        @if(session('success'))
            <div class="alert alert-success" role="status">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger" role="alert">
                <strong>Перевірте введені дані:</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="footer">
        <div class="container footer-content">
            <div>
                <strong>NovaShop</strong>
                <p>Сучасний інтернет-магазин</p>
            </div>
            <div>
                <p>Laravel 12 · PHP · SQLite</p>
                <p>Колоквіум · Варіант №6 · 2026</p>
            </div>
        </div>
    </footer>
</body>
</html>