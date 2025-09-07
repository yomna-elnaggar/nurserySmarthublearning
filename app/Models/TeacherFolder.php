<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TeacherFolder extends Model
{
    use HasFactory;

    
    protected $guarded = [];
    public function teacher(){
        return $this->belongsTo(Teacher::class,'teacher_id');
    }

    public function files()
    {
        return $this->hasMany(TeacherFile::class,'folder_id');
    }
}
