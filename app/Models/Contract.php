<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contract extends Model
{
    use HasFactory;

    protected $fillable = [
        'date',
        'client_name',
        'start_date',
        'end_date',
        'client_nid',
        'fee',
        'signature',
        'subscription_id',
        'nursery_id',
    ];

    public function subscription()
    {
        return $this->belongsTo(Subscription::class, 'subscription_id');
    }
    public function nursery()
    {
        return $this->belongsTo(Nursery::class , 'nursery_id');
    }
}
