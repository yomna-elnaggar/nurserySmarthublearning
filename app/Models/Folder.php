<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Folder extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function kid()
    {
        return $this->belongsTo(Kid::class,'kid_id');
    }

    public function files()
    {
        return $this->hasMany(File::class,'folder_id');
    }
}
