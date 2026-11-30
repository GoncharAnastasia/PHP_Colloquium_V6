<?php

namespace App\Http\Requests;

use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', Product::class) ?? false;
    }

    public function rules(): array
    {
        return [
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'price' => ['required', 'numeric', 'decimal:0,2', 'min:0.01', 'max:99999999.99'],
            'stock' => ['required', 'integer', 'min:0', 'max:1000000'],
            'is_active' => ['required', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.required' => 'Оберіть категорію товару.',
            'category_id.exists' => 'Обрана категорія не існує.',
            'name.required' => 'Введіть назву товару.',
            'price.required' => 'Введіть ціну товару.',
            'price.min' => 'Ціна повинна бути більшою за нуль.',
            'stock.required' => 'Введіть кількість товару.',
            'stock.min' => 'Кількість не може бути від’ємною.',
        ];
    }
}