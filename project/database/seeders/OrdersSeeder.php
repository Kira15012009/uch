<?php

namespace Database\Seeders;

use App\Models\Manufacturer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Size;
use Illuminate\Database\Seeder;

class OrdersSeeder extends Seeder
{
    public function run(): void
    {
        $ordersData = [
            ['order_num' => 1, 'date' => '2026-04-02', 'last' => 'Сидорова', 'first' => 'Анна', 'middle' => 'Дмитриевна', 'items' => [
                ['name' => 'Кроссовки детские «Звёздочка» экокожа', 'man' => 'Малыш-Спорт', 'size' => 20, 'qty' => 1],
                ['name' => 'Сандалии детские «Пчёлка» ортопедические летние', 'man' => 'Здоровый шаг', 'size' => 22, 'qty' => 1],
            ]],
            ['order_num' => 2, 'date' => '2026-04-05', 'last' => 'Павлова', 'first' => 'Елена', 'middle' => 'Петровна', 'items' => [
                ['name' => 'Сапоги зимние натуральная кожа', 'man' => 'Барбари', 'size' => 36, 'qty' => 1],
                ['name' => 'Босоножки «Песчаный берег» коричневые', 'man' => 'Стиль и комфорт', 'size' => 38, 'qty' => 1],
            ]],
            ['order_num' => 3, 'date' => '2026-04-08', 'last' => 'Васильева', 'first' => 'Ольга', 'middle' => 'Игоревна', 'items' => [
                ['name' => 'Сапоги трубы демисезонные замшевые', 'man' => 'Твой комфорт', 'size' => 37, 'qty' => 1],
                ['name' => 'Кроссовки летние кожаные', 'man' => 'Топ-Топ', 'size' => 37, 'qty' => 1],
                ['name' => 'Кроссовки «Стиль и комфорт»', 'man' => 'Стиль и комфорт', 'size' => 35, 'qty' => 1],
            ]],
            ['order_num' => 4, 'date' => '2026-04-12', 'last' => 'Лебедева', 'first' => 'Ирина', 'middle' => 'Владимировна', 'items' => [
                ['name' => 'Туфли женские натуральная кожа с металлическими вставками', 'man' => 'Кожевенные традиции', 'size' => 38, 'qty' => 1],
                ['name' => 'Демисезонные туфли натуральная кожа', 'man' => 'Модный силуэт', 'size' => 38, 'qty' => 1],
                ['name' => 'Босоножки женские «Летний бриз»', 'man' => 'Модный силуэт', 'size' => 39, 'qty' => 1],
                ['name' => 'Кроссовки кожаные', 'man' => 'Стиль и комфорт', 'size' => 36, 'qty' => 1],
                ['name' => 'Сапоги осенние натуральная кожа', 'man' => 'Барбари', 'size' => 39, 'qty' => 1],
            ]],
            ['order_num' => 5, 'date' => '2026-04-18', 'last' => 'Морозов', 'first' => 'Сергей', 'middle' => 'Павлович', 'items' => [
                ['name' => 'Кроссовки', 'man' => 'Топ-Топ', 'size' => 41, 'qty' => 1],
                ['name' => 'Ботинки мужские демисезонные', 'man' => 'Барбари', 'size' => 41, 'qty' => 1],
                ['name' => 'Кроссовки «Азимут Бег»', 'man' => 'Азимут', 'size' => 39, 'qty' => 1],
            ]],
            ['order_num' => 6, 'date' => '2026-04-22', 'last' => 'Михайлова', 'first' => 'Татьяна', 'middle' => 'Юрьевна', 'items' => [
                ['name' => 'Черные туфли в классическом стиле', 'man' => 'Барбари', 'size' => 40, 'qty' => 1],
                ['name' => 'Ботинки черные из натуральной кожи', 'man' => 'Кожевенные традиции', 'size' => 42, 'qty' => 1],
                ['name' => 'Ботинки зимние классические', 'man' => 'Барбари', 'size' => 41, 'qty' => 1],
            ]],
            ['order_num' => 7, 'date' => '2026-04-25', 'last' => 'Алексеев', 'first' => 'Артём', 'middle' => 'Евгеньевич', 'items' => [
                ['name' => 'Сапожки детские «Принцесса» кожаные', 'man' => 'Весна', 'size' => 18, 'qty' => 1],
                ['name' => 'Кроссовки детские «Звёздочка» экокожа', 'man' => 'Малыш-Спорт', 'size' => 21, 'qty' => 2],
                ['name' => 'Сандалии детские «Морячок» текстильные с фиксатором', 'man' => 'Карапуз', 'size' => 28, 'qty' => 1],
            ]],
            ['order_num' => 8, 'date' => '2026-04-28', 'last' => 'Николаев', 'first' => 'Владимир', 'middle' => 'Иванович', 'items' => [
                ['name' => 'Туфли из натуральной кожи', 'man' => 'Берестов', 'size' => 44, 'qty' => 1],
                ['name' => 'Кроссовки «Азимут Бег»', 'man' => 'Азимут', 'size' => 40, 'qty' => 3],
                ['name' => 'Кроссовки для бега «Драйв»', 'man' => 'Азимут', 'size' => 43, 'qty' => 2],
            ]],
            ['order_num' => 9, 'date' => '2026-05-05', 'last' => 'Смирнов', 'first' => 'Дмитрий', 'middle' => 'Владимирович', 'items' => [
                ['name' => 'Кроссовки детские «Гонщик» экокожа', 'man' => 'Топ-Топ', 'size' => 33, 'qty' => 1],
                ['name' => 'Сапожки детские «Медвежонок» демисезонные непромокаемые', 'man' => 'Северята', 'size' => 22, 'qty' => 2],
            ]],
            ['order_num' => 10, 'date' => '2026-05-08', 'last' => 'Павлова', 'first' => 'Елена', 'middle' => 'Петровна', 'items' => [
                ['name' => 'Туфли классические лодочки натуральная кожа', 'man' => 'Стиль и комфорт', 'size' => 35, 'qty' => 1],
                ['name' => 'Босоножки женские «Летний бриз»', 'man' => 'Модный силуэт', 'size' => 37, 'qty' => 1],
                ['name' => 'Демисезонные туфли натуральная кожа', 'man' => 'Модный силуэт', 'size' => 36, 'qty' => 1],
                ['name' => 'Кроссовки кожаные', 'man' => 'Стиль и комфорт', 'size' => 35, 'qty' => 2],
            ]],
        ];

        $sizes = Size::pluck('id', 'value')->toArray();

        foreach ($ordersData as $data) {
            $order = Order::updateOrCreate(
                ['id' => $data['order_num']],
                [
                    'number'                => $data['order_num'],
                    'user_id'               => null,
                    'customer_last_name'    => $data['last'],
                    'customer_first_name'   => $data['first'],
                    'customer_middle_name'  => $data['middle'],
                    'order_date'            => $data['date'] . ' 00:00:00',
                    'total'                 => 0,
                ]
            );

            OrderItem::where('order_id', $order->id)->delete();

            $total = 0;
            foreach ($data['items'] as $item) {
                $manufacturer = Manufacturer::where('name', $item['man'])->first();
                if (!$manufacturer) continue;

                $product = Product::where('name', $item['name'])->where('manufacturer_id', $manufacturer->id)->first();
                if (!$product) continue;

                $sizeId = $sizes[(string)$item['size']] ?? $sizes[$item['size']] ?? null;
                if (!$sizeId) continue;

                $variant = ProductVariant::where('product_id', $product->id)->where('size_id', $sizeId)->first();
                if (!$variant) continue;

                $lineTotal = $item['qty'] * (float) $product->price;
                $total += $lineTotal;

                OrderItem::create([
                    'order_id'           => $order->id,
                    'product_variant_id' => $variant->id,
                    'quantity'           => $item['qty'],
                    'unit_price'         => $product->price,
                ]);
            }
            $order->update(['total' => $total]);
        }
    }
}