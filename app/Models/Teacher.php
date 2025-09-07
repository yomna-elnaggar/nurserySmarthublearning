<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Teacher extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable,HasRoles;

     protected $guard_name = 'teacher'; 

    protected $guarded = [];
	
  
  	public function salaries()
    {
        return $this->morphMany(Salary::class, 'model');
    }

    // ***Delete associated salaries and trasactions when a teacher is deleted
    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($teacher) {
            // Delete associated salaries
            $teacher->salaries()->delete();

            $teacher->transactions()->delete();
        });
    }
   

    public function transactions()
    {
        return $this->morphMany(Transaction::class, 'model');
    }



    public function notes()
    {
        return $this->hasMany(TeacherNote::class,'teacher_id');
    }

    public function folders()
    {
        return $this->hasMany(TeacherFolder::class,'teacher_id');
    }

    public function files()
    {
        return $this->hasMany(TeacherFile::class,'teacher_id');
    }


    public function groups()
    {
        return $this->belongsToMany(Group::class ,'group_teacher','teacher_id','group_id');
    }

    public function subjects()
    {
        return $this->belongsToMany(Subject::class ,'subject_teacher','teacher_id','subject_id');
    }

    public function classrooms()
    {
        return $this->belongsToMany(Classroom::class, 'classroom_teacher','teacher_id','classroom_id');
    }

    public function teacherAttendances()
    {
        return $this->hasMany(TeacherAttendance::class,'teacher_id');
    }

    public function teacherLeaves()
    {
        return $this->hasMany(TeacherLeave::class,'teacher_id');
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


