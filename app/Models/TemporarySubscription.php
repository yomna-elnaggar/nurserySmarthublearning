<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TemporarySubscription extends Model
{
    use HasFactory;

    protected $fillable = ['kid_id', 'subscrip_date', 'hours', 'hourly_rate', 'total_price', 'status'];

    public function kid()
    {
        return $this->belongsTo(Kid::class);
    }
}
