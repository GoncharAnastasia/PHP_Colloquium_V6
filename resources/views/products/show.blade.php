@extends('layouts.app')

@section('title', $product->name)

@section('content')
    <div class="page-heading">
        <a href="{{ route('products.index') }}" class="btn btn-outline">
            ← Повернутися до каталогу
        </a>
    </div>

    <section class="panel product-details">
        <div class="product-visual">
            {{ mb_strtoupper(mb_substr($product->name, 0, 2)) }}
        </div>

        <div>
            <span class="product-category">
                {{ $product->category->name }}
            </span>

            <h1>{{ $product->name }}</h1>

            <div class="price">
                {{ number_format((float) $product->price, 2, ',', ' ') }} ₴
            </div>

            <p>
                @if(!$product->is_active)
                    <span class="badge badge-neutral">
                        Неактивний товар
                    </span>
                @elseif($product->stock > 0)
                    <span class="badge badge-success">
                        В наявності
                    </span>
                @else
                    <span class="badge badge-danger">
                        Немає в наявності
                    </span>
                @endif
            </p>

            <p class="muted">
                Кількість на складі: {{ $product->stock }} шт.
            </p>

            <h3>Опис товару</h3>

            <div class="description">{{ $product->description ?? 'Опис відсутній.' }}</div>

            <div class="actions">
                @can('update', $product)
                    <a
                        href="{{ route('products.edit', $product) }}"
                        class="btn btn-primary"
                    >
                        Редагувати товар
                    </a>
                @endcan

                @can('delete', $product)
                    <form
                        action="{{ route('products.destroy', $product) }}"
                        method="POST"
                        onsubmit="return confirm('Ви впевнені, що хочете видалити товар?');"
                    >
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn btn-danger">
                            Видалити товар
                        </button>
                    </form>
                @endcan
            </div>
        </div>
    </section>
@endsection