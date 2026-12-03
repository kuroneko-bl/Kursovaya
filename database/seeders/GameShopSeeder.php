<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Platform;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class GameShopSeeder extends Seeder
{
    public function run(): void
    {
        $categories = collect(['Консоли', 'Комплектующие', 'Периферия', 'Игры', 'Аксессуары'])
            ->mapWithKeys(fn (string $name): array => [
                $name => Category::query()->updateOrCreate(
                    ['name' => $name],
                    ['slug' => Str::slug($name), 'sort_order' => 0],
                ),
            ]);

        $brands = collect(['Sony', 'Microsoft', 'Nintendo', 'Logitech', 'Razer', 'HyperX', 'SteelSeries', 'Western Digital'])
            ->mapWithKeys(fn (string $name): array => [
                $name => Brand::query()->updateOrCreate(['name' => $name], ['slug' => Str::slug($name)]),
            ]);

        $platforms = collect(['PlayStation 5', 'Xbox Series X|S', 'Nintendo Switch', 'PC'])
            ->mapWithKeys(fn (string $name): array => [
                $name => Platform::query()->updateOrCreate(['name' => $name], ['slug' => Str::slug($name)]),
            ]);

        $products = [
            ['name' => 'PlayStation 5 Slim', 'sku' => 'GS-CON-001', 'category' => 'Консоли', 'brand' => 'Sony', 'platform' => 'PlayStation 5', 'price' => 64990, 'stock' => 7, 'featured' => true, 'description' => 'Игровая консоль для домашних игр, цифровых развлечений и сетевых игровых сервисов.', 'specifications' => ['Память' => '1 ТБ SSD', 'Формат' => 'Slim', 'Комплект' => 'Консоль и геймпад']],
            ['name' => 'Xbox Series X', 'sku' => 'GS-CON-002', 'category' => 'Консоли', 'brand' => 'Microsoft', 'platform' => 'Xbox Series X|S', 'price' => 59990, 'stock' => 5, 'featured' => true, 'description' => 'Домашняя игровая консоль с быстрым накопителем и поддержкой игр в высоком разрешении.', 'specifications' => ['Память' => '1 ТБ SSD', 'Формат' => 'Домашняя консоль', 'Комплект' => 'Консоль и геймпад']],
            ['name' => 'Nintendo Switch OLED', 'sku' => 'GS-CON-003', 'category' => 'Консоли', 'brand' => 'Nintendo', 'platform' => 'Nintendo Switch', 'price' => 34990, 'stock' => 8, 'featured' => true, 'description' => 'Портативная игровая система с ярким OLED-экраном и режимом подключения к телевизору.', 'specifications' => ['Экран' => 'OLED', 'Память' => '64 ГБ', 'Режимы' => 'Портативный и ТВ']],
            ['name' => 'Геймпад DualSense', 'sku' => 'GS-ACC-001', 'category' => 'Аксессуары', 'brand' => 'Sony', 'platform' => 'PlayStation 5', 'price' => 7990, 'stock' => 18, 'featured' => true, 'description' => 'Беспроводной контроллер с адаптивными триггерами и тактильной отдачей.', 'specifications' => ['Подключение' => 'Bluetooth, USB-C', 'Совместимость' => 'PlayStation 5', 'Цвет' => 'Белый']],
            ['name' => 'Игровая мышь DeathAdder Essential', 'sku' => 'GS-PER-001', 'category' => 'Периферия', 'brand' => 'Razer', 'platform' => 'PC', 'price' => 2990, 'stock' => 24, 'featured' => false, 'description' => 'Проводная игровая мышь с эргономичной формой и настраиваемыми кнопками.', 'specifications' => ['Подключение' => 'USB', 'Кнопки' => '5', 'Подсветка' => 'Зелёная']],
            ['name' => 'Гарнитура Cloud Stinger 2', 'sku' => 'GS-PER-002', 'category' => 'Периферия', 'brand' => 'HyperX', 'platform' => 'PC', 'price' => 6490, 'stock' => 12, 'featured' => false, 'description' => 'Лёгкая игровая гарнитура с микрофоном и мягкими амбушюрами.', 'specifications' => ['Подключение' => '3,5 мм', 'Микрофон' => 'Откидной', 'Совместимость' => 'ПК и консоли']],
            ['name' => 'Клавиатура Apex 3 TKL', 'sku' => 'GS-PER-003', 'category' => 'Периферия', 'brand' => 'SteelSeries', 'platform' => 'PC', 'price' => 8990, 'stock' => 9, 'featured' => false, 'description' => 'Компактная клавиатура для игр и повседневной работы за компьютером.', 'specifications' => ['Формат' => 'TKL', 'Подключение' => 'USB', 'Подсветка' => 'RGB']],
            ['name' => 'Контроллер Xbox Wireless', 'sku' => 'GS-ACC-002', 'category' => 'Аксессуары', 'brand' => 'Microsoft', 'platform' => 'Xbox Series X|S', 'price' => 6990, 'stock' => 14, 'featured' => false, 'description' => 'Беспроводной контроллер с текстурированными поверхностями и разъёмом для гарнитуры.', 'specifications' => ['Подключение' => 'Bluetooth, USB-C', 'Питание' => 'Батарейки AA', 'Совместимость' => 'Xbox и Windows']],
            ['name' => 'Mario Kart 8 Deluxe', 'sku' => 'GS-GAM-001', 'category' => 'Игры', 'brand' => 'Nintendo', 'platform' => 'Nintendo Switch', 'price' => 4990, 'stock' => 11, 'featured' => false, 'description' => 'Гоночная игра для Nintendo Switch. Подходит для одиночной игры и заездов с друзьями.', 'specifications' => ['Формат' => 'Картридж', 'Платформа' => 'Nintendo Switch', 'Возраст' => '6+']],
            ['name' => 'SSD WD Blue SN580 1 ТБ', 'sku' => 'GS-CMP-001', 'category' => 'Комплектующие', 'brand' => 'Western Digital', 'platform' => 'PC', 'price' => 8990, 'stock' => 6, 'featured' => false, 'description' => 'Твердотельный накопитель для игрового компьютера и быстрого хранения файлов.', 'specifications' => ['Объём' => '1 ТБ', 'Интерфейс' => 'NVMe', 'Форм-фактор' => 'M.2']],
        ];

        foreach ($products as $item) {
            Product::query()->updateOrCreate(
                ['sku' => $item['sku']],
                [
                    'name' => $item['name'],
                    'slug' => Str::slug($item['name']).'-'.Str::lower(Str::slug($item['sku'])),
                    'category_id' => $categories[$item['category']]->id,
                    'brand_id' => $brands[$item['brand']]->id,
                    'platform_id' => $platforms[$item['platform']]->id,
                    'description' => $item['description'],
                    'specifications' => $item['specifications'],
                    'image_path' => 'products/'.$item['sku'].'.jpg',
                    'price' => $item['price'],
                    'stock' => $item['stock'],
                    'is_featured' => $item['featured'],
                    'is_active' => true,
                ],
            );
        }

        $adminLogin = config('shop.admin.login');
        $adminPassword = config('shop.admin.password');

        if (filled($adminLogin) && filled($adminPassword)) {
            User::query()->updateOrCreate(
                ['login' => $adminLogin],
                [
                    'last_name' => 'Администратор',
                    'first_name' => 'GameShop',
                    'middle_name' => '',
                    'phone' => '8(900)000-00-00',
                    'email' => config('shop.admin.email'),
                    'password' => Hash::make($adminPassword),
                    'is_admin' => true,
                    'is_blocked' => false,
                ],
            );
        }
    }
}
