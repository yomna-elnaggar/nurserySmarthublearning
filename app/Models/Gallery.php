<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function medias()
    {
        return $this->hasMany(GalleryMedia::class,'gallery_id');
    }

    public function classroom(){
        return $this->belongsTo(Classroom::class,'classroom_id');
    }
}
