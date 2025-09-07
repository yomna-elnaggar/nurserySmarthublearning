<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Classroom extends Model
{
    use HasFactory;


    protected $guarded = [];
    protected $table = 'classrooms';
    protected $fillable = [
        'name',
        'status',
        'image',
        'subjects_id',
        'nursery_id'
    ];


    public function subjects()
    {
        return $this->belongsToMany(Subject::class);
    }

    public function teachers()
    {
        return $this->belongsToMany(Teacher::class, 'classroom_teacher','classroom_id','teacher_id');
    }

    public function kids()
    {
        return $this->hasMany(Kid::class,'classroom_id');
    }
    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }
  
  	public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
  
  	public function scopeForNursery($query)
    {
        $nursery_id = auth('admin')->user()->nursery_id;
        return $query->where('nursery_id',$nursery_id);
    }
}
