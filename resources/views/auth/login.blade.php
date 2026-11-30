@extends('layouts.app')

@section('title', 'Вхід до системи')

@section('content')
    <div class="panel auth-panel">
        <span class="product-category">NovaShop Account</span>

        <h1>Вітаємо!</h1>

        <p class="muted">
            Увійдіть до свого облікового запису, щоб продовжити роботу.
        </p>

        <form action="{{ route('login.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="email">Електронна пошта</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    class="form-control"
                    value="{{ old('email') }}"
                    placeholder="example@email.com"
                    autocomplete="email"
                    required
                    autofocus
                >

                @error('email')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Пароль</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    class="form-control"
                    placeholder="Введіть пароль"
                    autocomplete="current-password"
                    required
                >

                @error('password')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <button
                type="submit"
                class="btn btn-primary"
                style="width: 100%;"
            >
                Увійти до системи
            </button>
        </form>

        <div class="actions">
            <a href="{{ route('products.index') }}">
                ← Повернутися до каталогу
            </a>
        </div>
    </div>
@endsection