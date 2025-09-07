<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $fillable =
    [
        'fullName',
        'schoolName',
        'logo',
        'email',
        'phone',
        'land_line',
        'Address',
        'facebook_link',
        'post_code',
        'nursery_id'
    ];

    public function getLogoAttribute($value)
    {
        return $value ? $value : asset('asset/assets/images/picture.png');
    }
}
