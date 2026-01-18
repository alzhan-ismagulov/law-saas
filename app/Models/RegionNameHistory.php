<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RegionNameHistory extends Model
{
    protected $table = 'region_names_history';
    protected $fillable = ['region_id', 'name', 'active_from', 'active_to'];

    public function region()
    {
        return $this->belongsTo(Region::class);
    }
}
