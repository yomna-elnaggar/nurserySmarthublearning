<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Admin extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable,HasRoles;

    protected $guard_name = 'admin';
    protected $guarded = [];
  
  
  	public function salaries()
    {
        return $this->morphMany(Salary::class, 'model');
    }

    public function transactions()
    {
        return $this->morphMany(Transaction::class, 'model');
    }
  
  
  	protected static function boot()
    {
        parent::boot();

        static::deleting(function ($admin) {
            // Delete associated salaries
            $admin->salaries()->delete();

            $admin->transactions()->delete();
        });
    }
  
  	public function nursery()
    {
        return $this->belongsTo(Nursery::class, 'nursery_id');
    }
    
}
