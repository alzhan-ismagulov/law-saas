<?php

namespace App\Http\Controllers;

use App\Models\Region;
use App\Models\RegionNameHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class RegionController extends Controller
{
    public function index()
    {
        $regions = Region::with('namesHistory')->get();
        return view('regions.index', compact('regions'));
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required|string|unique:regions,current_name']);

        // 1. Создаем сам регион
        $region = Region::create(['current_name' => $request->name]);

        // 2. Создаем первую запись в истории (с начала текущего дня)
        RegionNameHistory::create([
            'region_id' => $region->id,
            'name' => $request->name,
            'active_from' => Carbon::now()->startOfDay(),
        ]);

        return redirect()->back()->with('status', 'Регион успешно добавлен');
    }

    public function update(Request $request, Region $region)
    {
        $request->validate(['name' => 'required|string']);

        // Если название изменилось — сохраняем историю
        if ($region->current_name !== $request->name) {
            $now = Carbon::now()->startOfDay();

            // Закрываем текущую запись в истории
            $region->namesHistory()
                ->whereNull('active_to')
                ->update(['active_to' => $now->copy()->subDay()]);

            // Создаем новую запись в истории
            RegionNameHistory::create([
                'region_id' => $region->id,
                'name' => $request->name,
                'active_from' => $now,
            ]);

            // Обновляем текущее название в основной таблице
            $region->update(['current_name' => $request->name]);
        }

        return redirect()->back()->with('status', 'Регион переименован. История сохранена.');
    }
}
