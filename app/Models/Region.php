<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Region extends Model
{
    protected $fillable = ['current_name'];

    public function namesHistory()
    {
        return $this->hasMany(RegionNameHistory::class);
    }

    /**
     * Получить название региона на конкретную дату
     * Полезно для старых дел и профилей
     */
    public function getNameAtDate($date)
    {
        $targetDate = Carbon::parse($date)->format('Y-m-d');

        $history = $this->namesHistory()
            ->where('active_from', '<=', $targetDate)
            ->where(function ($query) use ($targetDate) {
                $query->whereNull('active_to')
                      ->orWhere('active_to', '>=', $targetDate);
            })
            ->first();

        return $history ? $history->name : $this->current_name;
    }
}
