<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Group extends Model
{
    use HasFactory;
    protected $guarded = [];

    protected $fillable = [
        'name',
        'status',
        'nursery_id'
    ];
    public function kids()
    {
        return $this->belongsToMany(Kid::class ,'group_kid','group_id','kid_id');
    }
  
  	public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
  
  	public function scopeForNursery($query)
    {
        $nursery_id = auth('admin')->user()->nursery_id;
        return $query->where('nursery_id',$nursery_id);
    }

}
