<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TeacherLeave extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function teacher(){
        return $this->belongsTo(Teacher::class,'teacher_id');
    }
    public function leave(){
        return $this->belongsTo(Leave::class,'leave_id');
    }
}
