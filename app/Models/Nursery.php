<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Nursery extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function package(){
        return $this->belongsTo(Package::class,'package_id');
    }

    public function admins()
    {
        return $this->hasMany(Admin::class,'nursery_id');
    }
  
  	public function kids()
    {
        return $this->hasMany(Kid::class,'nursery_id');
    }
  
}
