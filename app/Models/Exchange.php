<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Exchange extends Model
{
    use HasFactory;

    protected $fillable = [
        'quantity',
        'date',
        'description',
        'nursery_id',
        'exchange_by',
        'stock_id'
    ];


    public function stock(){
        return $this->belongsTo(Stock::class,'stock_id');
    }

    public function exchangedBy(){
        return $this->belongsTo(Admin::class,'exchange_by');
    }

    public function scopeForNursery($query)
    {
        $nursery_id = auth('admin')->user()->nursery_id;
        return $query->where('nursery_id',$nursery_id);
    }
}
