<?php

namespace App\Http\Controllers\Web;

use App\DTO\ProductData;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use App\Services\ProductService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __construct(
        private readonly ProductService $service
    ) {}

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Product::class);

        $products = $this->service->paginate(
            includeInactive: $request->user()?->isAdmin() ?? false
        );

        return view('products.index', compact('products'));
    }

    public function create(): View
    {
        Gate::authorize('create', Product::class);

        $categories = $this->service->categories();

        return view('products.create', compact('categories'));
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        $product = $this->service->create(
            ProductData::fromArray($request->validated())
        );

        return redirect()
            ->route('products.show', $product)
            ->with('success', 'Товар успішно створено.');
    }

    public function show(Product $product): View
    {
        Gate::authorize('view', $product);

        $product = $this->service->details($product);

        return view('products.show', compact('product'));
    }

    public function edit(Product $product): View
    {
        Gate::authorize('update', $product);

        $categories = $this->service->categories();

        return view('products.edit', compact('product', 'categories'));
    }

    public function update(
        UpdateProductRequest $request,
        Product $product
    ): RedirectResponse {
        $product = $this->service->update(
            $product,
            ProductData::fromArray($request->validated())
        );

        return redirect()
            ->route('products.show', $product)
            ->with('success', 'Товар успішно оновлено.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        Gate::authorize('delete', $product);

        $this->service->delete($product);

        return redirect()
            ->route('products.index')
            ->with('success', 'Товар успішно видалено.');
    }
}