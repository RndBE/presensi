<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LocationPoint extends Model
{
    protected $table = 'location_points';

    protected $guarded = [];

    public function locationSetting()
    {
        return $this->belongsTo(LocationSetting::class);
    }
}
