<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SuperPayment extends Model
{
    use HasFactory;

    protected $guarded = [];
  
   public function nursery()
    {
        return $this->belongsTo(Nursery::class);
    }
  
  	 public function items()
    {
        return $this->hasMany(PaymentItems::class,'payment_id');
    }
}
