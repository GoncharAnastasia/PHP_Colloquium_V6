# NovaShop — Laravel Web & REST API

![PHP](https://img.shields.io/badge/PHP-8.4-777BB4?logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?logo=laravel&logoColor=white)
![SQLite](https://img.shields.io/badge/SQLite-Database-003B57?logo=sqlite)
![Tests](https://img.shields.io/badge/Tests-22%20passed-brightgreen)
![Architecture](https://img.shields.io/badge/Architecture-Service%20Layer-blue)

## Інформація про роботу

**Тема:** Архітектурний аудит та оптимізація PHP/Laravel-застосунку.

**Вид роботи:** Колоквіум.

**Варіант:** №6.

**Виконала:** Гончар Анастасія Романівна.

**Спеціальність:** Комп'ютерні науки.

**Рік:** 2026.

## Опис проєкту

NovaShop — навчальний вебзастосунок інтернет-магазину, реалізований на базі Laravel 12 із використанням багаторівневої архітектури.

Основною метою проєкту є демонстрація принципу єдиної відповідальності (SRP), розмежування архітектурних компонентів, забезпечення безпеки та повторного використання бізнес-логіки у Web та REST API.

## Функціональні можливості

- Перегляд каталогу товарів.
- Перегляд детальної інформації про товар.
- Автентифікація користувачів.
- Розмежування ролей адміністратора та покупця.
- Створення, редагування та видалення товарів.
- Керування активністю товарів.
- Валідація вхідних даних.
- REST API для роботи з товарами.
- Авторизація API через Laravel Sanctum.
- Серверний рендеринг сторінок через Blade.
- Автоматизоване тестування.

## Технології

| Технологія | Призначення |
|---|---|
| PHP 8.4 | Серверна мова програмування |
| Laravel 12 | Backend-фреймворк |
| SQLite | Реляційна база даних |
| Eloquent ORM | Робота з моделями та базою даних |
| Blade | Серверний рендеринг HTML |
| HTML5 / CSS3 | Інтерфейс користувача |
| Laravel Sanctum | Автентифікація API |
| PHPUnit | Автоматизоване тестування |
| Composer | Керування залежностями |
| Git / GitHub | Контроль версій |
| Laravel to UML | Генерація UML-діаграми |

## Архітектура застосунку

```mermaid
flowchart TD
    W[Web / Blade] --> WC[Web Controller]
    A[REST API] --> AC[API Controller]
    WC --> FR[FormRequest]
    AC --> FR
    FR --> P[ProductPolicy]
    FR --> DTO[ProductData DTO]
    DTO --> S[ProductService]
    S --> M[Eloquent Models]
    M --> DB[(SQLite)]
    S --> WC
    S --> AC
    AC --> R[ProductResource]
    R --> J[JSON Response]
    WC --> B[Blade / Redirect]
```

Web та API використовують спільний ProductService, що забезпечує повторне використання бізнес-логіки та узгодженість операцій із базою даних.

## Моделі предметної області

| Модель | Призначення |
|---|---|
| User | Користувачі та ролі |
| Category | Категорії товарів |
| Product | Товари каталогу |
| Order | Замовлення |
| OrderItem | Позиції замовлень |
| Review | Відгуки користувачів |

Моделі Order, OrderItem та Review формують основу для подальшого розширення функціональності магазину.

## Структура проєкту

```text
app/
├── DTO/
│   └── ProductData.php
├── Services/
│   └── ProductService.php
├── Models/
│   ├── User.php
│   ├── Category.php
│   ├── Product.php
│   ├── Order.php
│   ├── OrderItem.php
│   └── Review.php
├── Policies/
│   └── ProductPolicy.php
└── Http/
    ├── Controllers/
    │   ├── Web/
    │   └── Api/
    ├── Requests/
    └── Resources/

database/
├── migrations/
└── seeders/

resources/views/
├── layouts/
├── auth/
└── products/

routes/
├── web.php
└── api.php

tests/Feature/
├── ProductWebApiTest.php
├── ProductAuthorizationTest.php
└── ProductSecurityTest.php

docs/
├── Architecture_Audit.md
└── NovaShop_UML.pdf
```

## REST API

Усі наведені API-маршрути захищено middleware auth:sanctum.

| Метод | Endpoint | Призначення |
|---|---|---|
| GET | /api/v1/products | Отримання каталогу |
| POST | /api/v1/products | Створення товару |
| GET | /api/v1/products/{product} | Отримання товару |
| PUT / PATCH | /api/v1/products/{product} | Оновлення товару |
| DELETE | /api/v1/products/{product} | Видалення товару |
| GET | /api/v1/user | Дані авторизованого користувача |

Операції створення, оновлення та видалення товарів доступні лише адміністратору.

## Безпека

У проєкті реалізовано:

- FormRequest Validation.
- Policy-based Authorization.
- Mass Assignment Protection через $fillable.
- Приведення типів через casts().
- CSRF Protection.
- XSS Protection через екранування Blade.
- HTTP Method Spoofing.
- Laravel Sanctum Authentication.
- Обмеження частоти спроб входу.
- Хешування паролів.
- Транзакції бази даних.

## Встановлення та запуск

Необхідне програмне забезпечення:

- PHP 8.2 або новіший.
- Composer.
- SQLite та відповідне PHP-розширення.
- Git.

Після клонування репозиторію виконати:

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan serve
```

Для локального запуску в конфігурації .env необхідно використовувати DB_CONNECTION=sqlite.

Відкрити у браузері:

http://127.0.0.1:8000

## Автоматизоване тестування

Для запуску тестів:

```bash
DB_CONNECTION=sqlite DB_DATABASE=:memory: DB_URL= php artisan test
```

### Результати контрольного тестування

| Показник | Результат |
|---|---|
| Успішні тести | 22 |
| Невдалі тести | 0 |
| Assertions | 82 |
| Тривалість контрольного запуску | 0,34 с |

Тестування підтвердило ідентичність бізнес-даних після виконання операцій store та update через Web і REST API, а також коректність перевірених механізмів авторизації, валідації та безпеки.

## Аудит та оптимізація маршрутів

```bash
php artisan route:list --except-vendor -v
php artisan route:cache
php artisan about --only=cache
php artisan route:clear
```

Перевірено створення та очищення кешу маршрутів, а також працездатність застосунку після кешування.

## UML-діаграма та документація

- [UML-діаграма класів](docs/NovaShop_UML.pdf)
- [Архітектурний аудит та порівняння коду](docs/Architecture_Audit.md)

UML-діаграму автоматично згенеровано за допомогою пакета andyabih/laravel-to-uml.

## Висновок

У результаті виконання колоквіуму розроблено Laravel-застосунок із розділенням відповідальностей між контролерами, сервісами, DTO, FormRequest, Policy, моделями та API Resources.

Реалізована архітектура забезпечує повторне використання бізнес-логіки, спрощує підтримку коду та створює основу для подальшого масштабування системи.

---

**NovaShop | PHP & Laravel | Колоквіум | Варіант №6 | 2026**