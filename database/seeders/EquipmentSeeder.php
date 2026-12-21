<?php

namespace Database\Seeders;

use App\Models\Equipment;
use Illuminate\Database\Seeder;

class EquipmentSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['workshop' => 'Доменный цех', 'name' => 'Доменная печь №1', 'inventory' => '001001'],
            ['workshop' => 'Доменный цех', 'name' => 'Ленточный конвейер', 'inventory' => '010342'],
            ['workshop' => 'Сталеплавильный цех', 'name' => 'Конвертер №2', 'inventory' => '002015'],
            ['workshop' => 'Сталеплавильный цех', 'name' => 'Мостовой кран', 'inventory' => '001877'],
            ['workshop' => 'Прокатный цех', 'name' => 'Прокатный стан', 'inventory' => '004512'],
            ['workshop' => 'Прокатный цех', 'name' => 'Мостовой кран №4', 'inventory' => '004599'],
            ['workshop' => 'Литейный цех', 'name' => 'Литейный конвейер', 'inventory' => '005120'],
            ['workshop' => 'Литейный цех', 'name' => 'Мостовой кран №2', 'inventory' => '005188'],
        ];

        foreach ($items as $item) {
            Equipment::firstOrCreate(['inventory' => $item['inventory']], $item);
        }
    }
}
