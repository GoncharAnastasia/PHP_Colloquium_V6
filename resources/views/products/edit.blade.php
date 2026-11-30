@extends('layouts.app')

@section('title', 'Редагування товару')

@section('content')
    <div class="panel form-panel">
        <span class="product-category">NovaShop · Administration</span>

        <h1>Редагування товару</h1>

        <p class="muted">
            Оновіть інформацію про товар «{{ $product->name }}».
        </p>

        <form
            action="{{ route('products.update', $product) }}"
            method="POST"
        >
            @method('PUT')

            @include('products.form', [
                'buttonText' => 'Зберегти зміни'
            ])
        </form>
    </div>
@endsection