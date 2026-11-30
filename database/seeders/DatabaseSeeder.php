<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (!app()->environment('local', 'testing')) {
            return;
        }

        $admin = User::updateOrCreate(
            ['email' => 'admin@novashop.test'],
            [
                'name' => 'Адміністратор',
                'password' => Hash::make('Admin2026!'),
            ]
        );

        $admin->forceFill(['role' => 'admin'])->save();

        $customer = User::updateOrCreate(
            ['email' => 'customer@novashop.test'],
            [
                'name' => 'Покупець',
                'password' => Hash::make('Customer2026!'),
            ]
        );

        $customer->forceFill(['role' => 'customer'])->save();

        $electronics = Category::updateOrCreate(
            ['slug' => 'electronics'],
            [
                'name' => 'Електроніка',
                'description' => 'Сучасні електронні пристрої.',
                'is_active' => true,
            ]
        );

        $accessories = Category::updateOrCreate(
            ['slug' => 'accessories'],
            [
                'name' => 'Аксесуари',
                'description' => 'Аксесуари для техніки.',
                'is_active' => true,
            ]
        );

        $home = Category::updateOrCreate(
            ['slug' => 'smart-home'],
            [
                'name' => 'Розумний дім',
                'description' => 'Технології для комфортного життя.',
                'is_active' => true,
            ]
        );

        $products = [
            [
                'category_id' => $electronics->id,
                'name' => 'Apple iPhone 17 Pro',
                'description' => 'Сучасний смартфон із потужним процесором та професійною камерою.',
                'price' => '59999.00',
                'stock' => 12,
                'is_active' => true,
            ],
            [
                'category_id' => $electronics->id,
                'name' => 'Apple MacBook Air M3',
                'description' => 'Легкий та продуктивний ноутбук для навчання, роботи й творчості.',
                'price' => '45999.00',
                'stock' => 8,
                'is_active' => true,
            ],
            [
                'category_id' => $accessories->id,
                'name' => 'Apple AirPods Pro 3',
                'description' => 'Бездротові навушники з активним шумозаглушенням.',
                'price' => '12999.00',
                'stock' => 24,
                'is_active' => true,
            ],
            [
                'category_id' => $accessories->id,
                'name' => 'Logitech MX Master 3S',
                'description' => 'Ергономічна бездротова миша для продуктивної роботи.',
                'price' => '4299.00',
                'stock' => 15,
                'is_active' => true,
            ],
            [
                'category_id' => $home->id,
                'name' => 'Xiaomi Smart Air Purifier 4',
                'description' => 'Розумний очищувач повітря з можливістю дистанційного керування.',
                'price' => '7999.00',
                'stock' => 6,
                'is_active' => true,
            ],
            [
                'category_id' => $home->id,
                'name' => 'Philips Hue Smart Lamp',
                'description' => 'Розумне освітлення з налаштуванням кольору та яскравості.',
                'price' => '2499.00',
                'stock' => 0,
                'is_active' => true,
            ],
            [
                'category_id' => $electronics->id,
                'name' => 'Samsung Galaxy Tab S10',
                'description' => 'Планшет для роботи, навчання та мультимедіа.',
                'price' => '32999.00',
                'stock' => 10,
                'is_active' => true,
            ],
            [
                'category_id' => $accessories->id,
                'name' => 'Anker Power Bank 20000',
                'description' => 'Портативний акумулятор для заряджання мобільних пристроїв.',
                'price' => '2999.00',
                'stock' => 18,
                'is_active' => true,
            ],
            [
                'category_id' => $electronics->id,
                'name' => 'Тестовий неактивний товар',
                'description' => 'Товар для перевірки розмежування прав доступу.',
                'price' => '999.00',
                'stock' => 5,
                'is_active' => false,
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(
                ['name' => $product['name']],
                $product
            );
        }
    }
}