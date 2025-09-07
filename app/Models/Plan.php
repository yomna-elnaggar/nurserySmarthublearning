<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    use HasFactory;
    
    protected $guarded = [];
    
    protected $fillable = ['name', 'duration', 'price', 'features', 'nursery_id'];

    
    
    public function permanentSubscriptions()
    {
        return $this->hasMany(PermanentSubscription::class);
    }
}
