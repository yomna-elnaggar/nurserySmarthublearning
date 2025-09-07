<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Models\Permission ;

class Package extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function nurseries()
    {
        return $this->hasMany(Nursery::class,'package_id');
    }

    public function permissions()
    {
        return $this->belongsToMany(Permission::class, 'package_permissions','package_id','permission_id');
    }


}
