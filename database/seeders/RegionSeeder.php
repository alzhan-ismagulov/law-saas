<?php

namespace Database\Seeders;

use App\Models\Region;
use App\Models\RegionNameHistory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class RegionSeeder extends Seeder
{
    public function run(): void
    {
        // Список регионов Казахстана
        $regions = [
            'г. Алматы', 'г. Астана', 'г. Шымкент',
            'Алматинская область', 'Акмолинская область',
            'Абайская область', 'Жетысуская область',
            'Улытауская область', 'Актюбинская область',
            'Атырауская область', 'Западно-Казахстанская область',
            'Жамбылская область', 'Карагандинская область',
            'Костанайская область', 'Кызылординская область',
            'Мангистауская область', 'Павлодарская область',
            'Северо-Казахстанская область', 'Туркестанская область',
            'Восточно-Казахстанская область'
        ];

        foreach ($regions as $name) {
            // Создаем запись в основной таблице
            $region = Region::create(['current_name' => $name]);

            // Создаем запись в истории, чтобы система знала название региона с 2000 года
            RegionNameHistory::create([
                'region_id' => $region->id,
                'name' => $name,
                'active_from' => Carbon::create(2000, 1, 1),
            ]);
        }
    }
}
