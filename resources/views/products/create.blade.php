@extends('layouts.app')

@section('title', 'Додавання товару')

@section('content')
    <div class="panel form-panel">
        <span class="product-category">NovaShop · Administration</span>

        <h1>Додавання нового товару</h1>

        <p class="muted">
            Заповніть інформацію для додавання товару до каталогу.
        </p>

        <form action="{{ route('products.store') }}" method="POST">
            @include('products.form', [
                'buttonText' => 'Створити товар'
            ])
        </form>
    </div>
@endsection