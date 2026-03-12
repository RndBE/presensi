<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Karyawan extends Model
{
    use HasFactory;

    protected $table = 'karyawans';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guarded = [];

    public function employmentInfo()
    {
        return $this->hasOne(EmploymentInfo::class);
    }

    public function payrollInfo()
    {
        return $this->hasOne(PayrollInfo::class);
    }

    public function assignedLocations()
    {
        return $this->belongsToMany(
            LocationSetting::class,
            'location_employee',
            'karyawans_id',         // FK karyawan di pivot
            'location_setting_id'   // FK lokasi di pivot
        );
    }
}
