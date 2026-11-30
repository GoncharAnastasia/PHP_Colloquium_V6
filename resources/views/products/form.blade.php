@csrf

<div class="form-group">
    <label for="name">Назва товару</label>

    <input
        type="text"
        id="name"
        name="name"
        class="form-control"
        value="{{ old('name', $product->name ?? '') }}"
        placeholder="Введіть назву товару"
        maxlength="255"
        required
    >

    @error('name')
        <div class="field-error">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label for="category_id">Категорія</label>

    <select
        id="category_id"
        name="category_id"
        class="form-control"
        required
    >
        <option value="">Оберіть категорію</option>

        @foreach($categories as $category)
            <option
                value="{{ $category->id }}"
                @selected(old('category_id', $product->category_id ?? '') == $category->id)
            >
                {{ $category->name }}
            </option>
        @endforeach
    </select>

    @error('category_id')
        <div class="field-error">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label for="description">Опис товару</label>

    <textarea
        id="description"
        name="description"
        class="form-control"
        placeholder="Введіть детальний опис товару"
        maxlength="5000"
    >{{ old('description', $product->description ?? '') }}</textarea>

    @error('description')
        <div class="field-error">{{ $message }}</div>
    @enderror
</div>

<div class="form-grid">
    <div class="form-group">
        <label for="price">Ціна, грн</label>

        <input
            type="number"
            id="price"
            name="price"
            class="form-control"
            value="{{ old('price', $product->price ?? '') }}"
            placeholder="0.00"
            min="0.01"
            max="99999999.99"
            step="0.01"
            required
        >

        @error('price')
            <div class="field-error">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group">
        <label for="stock">Кількість на складі</label>

        <input
            type="number"
            id="stock"
            name="stock"
            class="form-control"
            value="{{ old('stock', $product->stock ?? 0) }}"
            min="0"
            max="1000000"
            step="1"
            required
        >

        @error('stock')
            <div class="field-error">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="checkbox-group">
    <input type="hidden" name="is_active" value="0">

    <input
        type="checkbox"
        id="is_active"
        name="is_active"
        value="1"
        @checked(old('is_active', $product->is_active ?? true))
    >

    <label for="is_active">
        Активний товар (відображати в каталозі)
    </label>
</div>

@error('is_active')
    <div class="field-error">{{ $message }}</div>
@enderror

<div class="actions">
    <button type="submit" class="btn btn-primary">
        {{ $buttonText ?? 'Зберегти товар' }}
    </button>

    <a href="{{ route('products.index') }}" class="btn btn-outline">
        Скасувати
    </a>
</div>