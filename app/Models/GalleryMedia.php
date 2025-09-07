<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GalleryMedia extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function gallery(){
        return $this->belongsTo(Gallery::class,'gallery_id');
    }
}
