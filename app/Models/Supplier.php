<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'phone',
        'address',
        'nursery_id'
    ];
  
  public function scopeForNursery($query)
    {
        $nursery_id = auth('admin')->user()->nursery_id;
        return $query->where('nursery_id',$nursery_id);
    }
}

