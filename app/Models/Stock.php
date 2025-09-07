<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stock extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'quantity',
      	'rest',
        'price',
        'image',
        'date',
        'description',
        'nursery_id',
        'supplier_id'
    ];
  
   public function supplier(){
        return $this->belongsTo(Supplier::class,'supplier_id');
    }
  public function scopeForNursery($query)
    {
        $nursery_id = auth('admin')->user()->nursery_id;
        return $query->where('nursery_id',$nursery_id);
    }
  
  public function files(){
        return $this->hasMany(StockFile::class,'stock_id');
    }
}
