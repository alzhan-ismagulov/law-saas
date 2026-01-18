<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CaseTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    $types = [
        ['name' => 'Гражданские', 'slug' => 'civil'],
        ['name' => 'Уголовные', 'slug' => 'criminal'],
        ['name' => 'АППК', 'slug' => 'appk'],
        ['name' => 'КоАП', 'slug' => 'koap'],
    ];

    foreach ($types as $type) {
        \App\Models\CaseType::updateOrCreate(
            ['slug' => $type['slug']], // Поиск по slug
            ['name' => $type['name']]  // Обновление/создание имени
        );
    }
}
}
