<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobPosition extends Model
{
    use HasFactory;

    protected $table = 'job_positions';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guarded = [];

    public function parent()
    {
        return $this->belongsTo(JobPosition::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(JobPosition::class, 'parent_id');
    }

}
