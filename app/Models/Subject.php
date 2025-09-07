<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $fillable = [
        'name',
        'image',
        'status',
        'nursery_id'
    ];

    public function academic(){
        return $this->belongsTo(Academic::class,'academic_id');
    }

    public function classrooms()
    {
        return $this->belongsToMany(Classroom::class);
    }

    public function teachers()
    {
        return $this->belongsToMany(Teacher::class ,'subject_teacher','subject_id','teacher_id');
    }
    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }
  
 	public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
