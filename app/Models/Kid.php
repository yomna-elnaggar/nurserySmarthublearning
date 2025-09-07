<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kid extends Model
{
    use HasFactory;

    protected $guarded = [];


  
  	public function permanentSubscriptions()
    {
        return $this->hasOne(PermanentSubscription::class);
    }

    public function classroom(){
        return $this->belongsTo(Classroom::class,'classroom_id');
    }

    public function parent(){
        return $this->belongsTo(Parents::class,'parent_id');
    }

    public function folders()
    {
        return $this->hasMany(Folder::class,'kid_id');
    }

    public function files()
    {
        return $this->hasMany(File::class,'kid_id');
    }



    public function invoices()
    {
        return $this->hasMany(KidInvoice::class,'kid_id');
    }

    public function notes()
    {
        return $this->hasMany(KidNote::class,'kid_id');
    }

    public function kidAttendances()
    {
        return $this->hasMany(KidAttendance::class,'kid_id');
    }

    public function groups()
    {
        return $this->belongsToMany(Group::class ,'group_kid','kid_id','group_id');
    }

    public function assessments()
    {
        return $this->hasMany(Assessment::class,'kid_id');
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
