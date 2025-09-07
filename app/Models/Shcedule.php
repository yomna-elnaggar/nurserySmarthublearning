<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shcedule extends Model
{
    use HasFactory;

    protected $guarded = [];
    protected $table = 'teacher_schedual';
    protected $fillable = [
        'teacher_id', 'classroom_id', 'subject_id', 'set_date', 'start_time', 'end_time', 'nursery_id',
    ];
    protected $dates = ['set_date'];

    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function classroom()
    {
        return $this->belongsTo(Classroom::class);
    }
}
