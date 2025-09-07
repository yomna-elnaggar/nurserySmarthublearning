<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function package(){
        return $this->belongsTo(Package::class,'package_id');
    }
  
  
    public function nursery(){
        return $this->belongsTo(Nursery::class,'nursery_id');
    }
    public function contract(){
        return $this->hasOne(Contract::class,'subscription_id');
    }
}
