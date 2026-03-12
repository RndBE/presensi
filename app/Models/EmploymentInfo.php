<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmploymentInfo extends Model
{
    use HasFactory;

    protected $table = 'employment_infos';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guarded = [];

     // Relasi job level
    public function jobLevel()
    {
        return $this->belongsTo(JobLevel::class, 'job_level_id');
    }

    // Relasi organization
    public function organization()
    {
        return $this->belongsTo(Organization::class, 'organization_id');
    }

    // Relasi job position
    public function jobPosition()
    {
        return $this->belongsTo(JobPosition::class, 'job_position_id');
    }

    public function grade()
    {
        return $this->belongsTo(Grade::class, 'grade_id');
    }

    public function classes()
    {
        return $this->belongsTo(ClassModel::class, 'class_id');
    }

    public function approvalLine()
    {
        return $this->belongsTo(Karyawan::class, 'approval_line_id');
    }

    public function manager()
    {
        return $this->belongsTo(Karyawan::class, 'manager_id');
    }
}
