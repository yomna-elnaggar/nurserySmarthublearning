<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TeacherFile extends Model
{
    use HasFactory;
    
    protected $guarded = [];
    public function folder()
    {
        return $this->belongsTo(TeacherFolder::class,'folder_id');
    }
}
