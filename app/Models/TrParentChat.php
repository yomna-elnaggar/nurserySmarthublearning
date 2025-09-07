<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrParentChat extends Model
{
    use HasFactory;

    protected $guarded = [];
    
    public function parent()
    {
        return $this->belongsTo(Parents::class, 'parent_id');
    }
    public function teacher()
    {
        return $this->belongsTo(Teacher::class, 'teacher_id');
    }
}
