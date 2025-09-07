<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PermanentSubscription extends Model
{
    use HasFactory;

    protected $fillable = [
        'kid_id',
        'plan_id',
        'paid_amount',
        'remaining_amount',
        'payment_type',
        'status',
        'start_date',
        'end_date',
        'remaining_days',
        'payment_date',
        'nursery_id',
    ];

    public function kid()
    {
        return $this->belongsTo(Kid::class);
    }

    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }

    public function getRemainingDaysAttribute()
    {
        $now = Carbon::now();
        $endDate = Carbon::parse($this->end_date);

        return $now->greaterThan($endDate) ? 0 : $endDate->diffInDays($now);
    }
}
