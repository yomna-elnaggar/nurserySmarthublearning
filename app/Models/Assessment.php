<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Assessment extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function teacher(){
        return $this->belongsTo(Teacher::class,'teacher_id');
    }

    public function subject(){
        return $this->belongsTo(Subject::class,'subject_id');
    }
  
  	public function kid(){
        return $this->belongsTo(Kid::class,'kid_id');
    }

    // public function scopeForNursery($query)
    // {
    //     return $query->where('nursery_id', auth()->user()->nursery_id);
    // }


}
