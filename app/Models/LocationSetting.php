<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LocationSetting extends Model
{

    protected $table = 'location_settings';

    protected $guarded = [];

    public function points()
    {
        return $this->hasMany(LocationPoint::class);
    }

    public function karyawan()
    {
        return $this->belongsToMany(
            Karyawan::class,
            'location_employee',
            'location_setting_id', // FK di pivot
            'karyawans_id'         // FK karyawan di pivot
        );
    }
}
