# Архітектурний аудит та оптимізація Laravel-застосунку NovaShop

## Колоквіум. Варіант №6

### 1. Загальна характеристика проєкту

NovaShop — вебзастосунок інтернет-магазину, розроблений з використанням PHP, Laravel 12, SQLite та шаблонізатора Blade.

Проєкт містить шість моделей предметної області:
- User;
- Category;
- Product;
- Order;
- OrderItem;
- Review.

Реалізовано два інтерфейси взаємодії із каталогом товарів: Web (SSR) та REST API.

Передбачено дві ролі користувачів: адміністратор та покупець.

### 2. Аналіз порушення принципу SRP

Single Responsibility Principle (SRP) — принцип єдиної відповідальності, відповідно до якого клас повинен мати одну основну причину для зміни.

У демонстраційному прикладі перевантаженого контролера можна виділити чотири відповідальності:

1. Валідація вхідних даних.
2. Перевірка прав доступу користувача.
3. Виконання бізнес-логіки та операцій з базою даних.
4. Формування HTTP-відповіді.

Поєднання цих відповідальностей в одному контролері ускладнює підтримку, повторне використання коду та автоматизоване тестування.

### 3. Код до рефакторингу

Наведені нижче методи є демонстраційним прикладом монолітного контролера для порівняння архітектурних підходів, а не кодом попередньої лабораторної роботи.

#### Метод store()

```php
public function store(Request $request)
{
    abort_unless(auth()->user()?->isAdmin(), 403);

    $validated = $request->validate([
        'category_id' => 'required|exists:categories,id',
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'price' => 'required|numeric|min:0.01',
        'stock' => 'required|integer|min:0',
        'is_active' => 'required|boolean',
    ]);

    $product = Product::create($validated);

    return redirect()
        ->route('products.show', $product)
        ->with('success', 'Товар успішно створено.');
}
```

#### Метод update()

```php
public function update(Request $request, Product $product)
{
    abort_unless(auth()->user()?->isAdmin(), 403);

    $validated = $request->validate([
        'category_id' => 'required|exists:categories,id',
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'price' => 'required|numeric|min:0.01',
        'stock' => 'required|integer|min:0',
        'is_active' => 'required|boolean',
    ]);

    $product->update($validated);

    return redirect()
        ->route('products.show', $product)
        ->with('success', 'Товар успішно оновлено.');
}
```

Недоліками такого підходу є дублювання правил валідації, змішування відповідальностей та складність повторного використання бізнес-логіки у Web та API.

### 4. Код після рефакторингу

#### Web ProductController: store()

```php
public function store(StoreProductRequest $request)
{
    $product = $this->service->create(
        ProductData::fromArray($request->validated())
    );

    return redirect()
        ->route('products.show', $product)
        ->with('success', 'Товар успішно створено.');
}
```

#### Web ProductController: update()

```php
public function update(
    UpdateProductRequest $request,
    Product $product
) {
    $product = $this->service->update(
        $product,
        ProductData::fromArray($request->validated())
    );

    return redirect()
        ->route('products.show', $product)
        ->with('success', 'Товар успішно оновлено.');
}
```

#### API ProductController: store()

```php
public function store(StoreProductRequest $request)
{
    $product = $this->service->create(
        ProductData::fromArray($request->validated())
    );

    return (new ProductResource($product))
        ->response()
        ->setStatusCode(201);
}
```

#### API ProductController: update()

```php
public function update(
    UpdateProductRequest $request,
    Product $product
) {
    $product = $this->service->update(
        $product,
        ProductData::fromArray($request->validated())
    );

    return new ProductResource($product);
}
```

### 5. Розподіл відповідальностей

| Компонент | Відповідальність |
|---|---|
| Web ProductController | Обробка HTTP-запитів та формування Web-відповідей |
| API ProductController | Обробка API-запитів та формування JSON-відповідей |
| StoreProductRequest | Валідація даних створення товару |
| UpdateProductRequest | Валідація даних оновлення товару |
| ProductPolicy | Авторизація операцій |
| ProductData | Передавання структурованих та типізованих даних |
| ProductService | Спільна бізнес-логіка та транзакції |
| ProductResource | Формування структури JSON |
| Product | Представлення сутності та взаємодія з базою даних |
| Blade | Серверне формування HTML-інтерфейсу |

### 6. Захист від Mass Assignment

Для моделей використано явне визначення дозволених атрибутів через властивість $fillable.

Модель Product:

```php
protected $fillable = [
    'category_id',
    'name',
    'description',
    'price',
    'stock',
    'is_active',
];

protected function casts(): array
{
    return [
        'category_id' => 'integer',
        'price' => 'decimal:2',
        'stock' => 'integer',
        'is_active' => 'boolean',
    ];
}
```

Модель Review:

```php
protected $fillable = [
    'user_id',
    'product_id',
    'rating',
    'comment',
];

protected function casts(): array
{
    return [
        'user_id' => 'integer',
        'product_id' => 'integer',
        'rating' => 'integer',
        'is_approved' => 'boolean',
    ];
}
```

Атрибут id моделі Product, атрибут is_approved моделі Review та атрибут role моделі User не включено до списків дозволеного масового присвоєння відповідних моделей.

Це обмежує можливість несанкціонованої зміни захищених атрибутів через механізм Mass Assignment.

### 7. Безпека SSR-інтерфейсу

Для серверного формування HTML використано шаблонізатор Blade.

Реалізовано такі механізми безпеки:

- Екранування користувацьких даних через синтаксис {{ }}.
- CSRF-захист форм через директиву @csrf.
- Підміна HTTP-методу через @method('PUT').
- Контроль відображення адміністративних елементів через @can.
- Серверна перевірка прав доступу через ProductPolicy.
- Автентифікація API через Laravel Sanctum.

### 8. Автоматизоване тестування

Для перевірки застосунку створено три основні класи функціональних тестів:

- ProductWebApiTest.
- ProductAuthorizationTest.
- ProductSecurityTest.

Перевірено:

- Ідентичність бізнес-даних у базі після створення товару через Web та API.
- Ідентичність бізнес-даних після оновлення товару через Web та API.
- Розмежування прав адміністратора, покупця та гостя.
- Валідацію некоректних вхідних даних.
- Захист від Mass Assignment.
- Коректність приведення типів атрибутів.
- Екранування потенційного XSS-вмісту.
- Наявність CSRF-токена та методу PUT у формі редагування.

Результати виконання:

- Успішних тестів: 22.
- Невдалих тестів: 0.
- Перевірок (assertions): 82.
- Тривалість контрольного запуску: 0,34 секунди.

Тестування виконувалося з використанням ізольованої бази SQLite in-memory.

### 9. Аудит маршрутизації

Для аналізу та оптимізації маршрутів використано команди:

```bash
php artisan route:list --except-vendor -v
php artisan route:cache
php artisan about --only=cache
php artisan route:clear
```

Підтверджено успішне створення та очищення кешу маршрутів.

Повторне автоматизоване тестування після кешування маршрутів завершилося успішно.

### 10. UML-діаграма

UML-діаграму класів автоматично згенеровано за допомогою пакета andyabih/laravel-to-uml версії 1.0.3.

Файл діаграми: NovaShop_UML.pdf.

Діаграма відображає шість моделей, зв'язки між ними та основні компоненти архітектури.

Обмеження автоматичної генерації: діаграма не відображає окремо обидва однойменні ProductController, ProductPolicy та ProductResource. Їхні відповідальності додатково описано в таблиці архітектурних компонентів.

### 11. Висновки

У процесі виконання колоквіуму розроблено Laravel-застосунок NovaShop із багаторівневою архітектурою.

Застосування принципу SRP дозволило розділити валідацію, авторизацію, бізнес-логіку та формування HTTP-відповідей між окремими компонентами.

Використання Service Layer та DTO забезпечило повторне використання бізнес-логіки у Web та REST API.

Застосування FormRequest, Policy, JsonResource, механізмів Mass Assignment Protection та Blade підвищило захищеність і структурованість застосунку.

Результати автоматизованого тестування підтвердили коректність перевірених сценаріїв роботи системи.

Отримана архітектура є модульною, придатною до розширення, підтримки та подальшого тестування.