@extends('layouts.app')

@section('title', 'Каталог товарів')

@section('content')
    <section class="hero">
        <span class="eyebrow">NovaShop · Online Store</span>

        <h1>Знайдіть більше.<br>Обирайте краще.</h1>

        <p>
            Сучасний каталог товарів, зручний інтерфейс
            та просте керування асортиментом.
        </p>
    </section>

    <div class="page-heading">
        <div>
            <h2>Каталог товарів</h2>

            <span class="muted">
                Знайдено товарів: {{ $products->total() }}
            </span>
        </div>

        @can('create', \App\Models\Product::class)
            <a href="{{ route('products.create') }}" class="btn btn-primary">
                + Додати товар
            </a>
        @endcan
    </div>

    <div class="product-grid">
        @forelse($products as $product)
            <article class="product-card">
                <div class="product-visual">
                    {{ mb_strtoupper(mb_substr($product->name, 0, 2)) }}
                </div>

                <div class="product-body">
                    <span class="product-category">
                        {{ $product->category->name }}
                    </span>

                    <h3>{{ $product->name }}</h3>

                    <p>
                        {{ \Illuminate\Support\Str::limit($product->description ?? 'Опис відсутній', 100) }}
                    </p>

                    <div>
                        @if(!$product->is_active)
                            <span class="badge badge-neutral">
                                Неактивний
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
                    </div>

                    <div class="price">
                        {{ number_format((float) $product->price, 2, ',', ' ') }} ₴
                    </div>

                    <div class="product-bottom">
                        <a
                            href="{{ route('products.show', $product) }}"
                            class="btn btn-primary"
                        >
                            Детальніше
                        </a>

                        @can('update', $product)
                            <a
                                href="{{ route('products.edit', $product) }}"
                                class="btn btn-outline"
                            >
                                Редагувати
                            </a>
                        @endcan
                    </div>
                </div>
            </article>
        @empty
            <div class="empty-state">
                <h2>Товарів поки немає</h2>

                <p class="muted">
                    Незабаром тут з’являться нові товари.
                </p>

                @can('create', \App\Models\Product::class)
                    <a
                        href="{{ route('products.create') }}"
                        class="btn btn-primary"
                    >
                        Створити перший товар
                    </a>
                @endcan
            </div>
        @endforelse
    </div>

    @if($products->hasPages())
        <div class="pagination">
            @if(!$products->onFirstPage())
                <a
                    href="{{ $products->previousPageUrl() }}"
                    class="btn btn-outline"
                >
                    ← Попередня
                </a>
            @endif

            <span class="muted">
                Сторінка {{ $products->currentPage() }}
                з {{ $products->lastPage() }}
            </span>

            @if($products->hasMorePages())
                <a
                    href="{{ $products->nextPageUrl() }}"
                    class="btn btn-outline"
                >
                    Наступна →
                </a>
            @endif
        </div>
    @endif
@endsection